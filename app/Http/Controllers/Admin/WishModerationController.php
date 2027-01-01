<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Wish;
use App\Notifications\HibaNotice;
use App\Services\Notify\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WishModerationController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['pending', 'open', 'rejected', 'all'], true)
            ? $request->query('tab')
            : 'pending';

        $search = trim((string) $request->query('q', ''));
        $query = Wish::with(['requester', 'category', 'district'])
            ->withCount(['handovers as active_handovers_count' => fn ($q) => $q->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])])
            ->when($tab !== 'all', fn ($q) => $q->where('status', $tab))
            ->when($search !== '', fn ($q) => $q->where(function ($where) use ($search) {
                $where->where('title', 'like', '%'.$search.'%')
                    ->orWhere('story', 'like', '%'.$search.'%')
                    ->orWhereHas('requester', fn ($user) => $user->where('name', 'like', '%'.$search.'%'));
            }))
            ->latest();

        return view('admin.wish-moderation', [
            'title' => __t('উইশলিস্ট মডারেশন — হীবা'),
            'activeNav' => 'admin.wishes.review',
            'tab' => $tab,
            'search' => $search,
            'wishes' => $query->paginate(15)->withQueryString(),
            'counts' => [
                'pending' => Wish::where('status', 'pending')->count(),
                'open' => Wish::where('status', 'open')->count(),
                'rejected' => Wish::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function approve(Request $request, Wish $wish)
    {
        abort_unless(in_array($wish->status, ['pending', 'rejected'], true), 409);
        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);

        $wish->update([
            'status' => 'open',
            'review_note' => $data['note'] ?? null,
        ]);
        AuditLog::record('wish.approved', $request->user()->id, Wish::class, $wish->id, ['note' => $data['note'] ?? null]);
        $this->notify($wish, __t('আপনার চাওয়া প্রকাশিত হয়েছে'), $data['note'] ?? __t('আপনার উইশলিস্ট যাচাই করে প্রকাশ করা হয়েছে।'), 'check_circle');

        return back()->with('status', __t('উইশলিস্ট অনুমোদন করে প্রকাশ করা হয়েছে।'));
    }

    public function bulkApprove(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:wishes,id'],
        ]);
        $ids = array_map('intval', $data['ids']);
        $wishes = Wish::whereIn('id', $ids)->where('status', 'pending')->get();
        if ($wishes->count() !== count($ids)) {
            return back()->withErrors(['ids' => __t('শুধু অপেক্ষমাণ উইশই একসাথে অনুমোদন করা যাবে। তালিকাটি রিফ্রেশ করে আবার চেষ্টা করুন।')]);
        }

        DB::transaction(function () use ($wishes, $request) {
            foreach ($wishes as $wish) {
                $wish->update(['status' => 'open', 'review_note' => null]);
                AuditLog::record('wish.approved', $request->user()->id, Wish::class, $wish->id, ['note' => null, 'bulk' => true]);
            }
        });
        foreach ($wishes as $wish) {
            $this->notify($wish, __t('আপনার চাওয়া প্রকাশিত হয়েছে'), __t('আপনার উইশলিস্ট যাচাই করে প্রকাশ করা হয়েছে।'), 'check_circle');
        }

        return back()->with('status', __t(':countটি উইশ অনুমোদন করে প্রকাশ করা হয়েছে।', [':count' => $wishes->count()]));
    }

    /** বর্তমান ফিল্টার/পাতা থেকে নির্বাচিত উইশ একসাথে moderate করা। */
    public function bulkModerate(Request $request)
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject,delete'],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:wishes,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $ids = array_map('intval', $data['ids']);
        $action = $data['action'];
        $note = trim((string) ($data['note'] ?? ''));

        if ($action === 'reject' && setting_bool('wishes.review_note_required', true) && $note === '') {
            throw ValidationException::withMessages(['note' => __t('একসাথে প্রত্যাখ্যানের জন্য কারণ লিখুন।')]);
        }

        $wishes = DB::transaction(function () use ($ids, $action, $note, $request) {
            $items = Wish::whereIn('id', $ids)->lockForUpdate()->get();
            if ($items->count() !== count($ids)) {
                throw ValidationException::withMessages(['ids' => __t('কিছু উইশ আর পাওয়া যাচ্ছে না। তালিকাটি রিফ্রেশ করে আবার চেষ্টা করুন।')]);
            }

            $allowedStatuses = match ($action) {
                'approve' => ['pending', 'rejected'],
                'reject' => ['pending', 'open'],
                default => array_keys(Wish::STATUSES),
            };
            if ($items->contains(fn ($wish) => ! in_array($wish->status, $allowedStatuses, true))) {
                throw ValidationException::withMessages(['ids' => __t('নির্বাচিত উইশের কিছুতে এই কাজটি করা যাবে না। কোনো পরিবর্তন হয়নি; তালিকা রিফ্রেশ করে উপযুক্ত উইশ বাছুন।')]);
            }

            if ($action === 'delete' || $action === 'reject') {
                $activeHandover = \App\Models\Handover::whereIn('wish_id', $ids)
                    ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])
                    ->exists();
                if ($activeHandover) {
                    throw ValidationException::withMessages(['ids' => __t('নির্বাচিত উইশের মধ্যে চলমান হস্তান্তর আছে। কোনো পরিবর্তন হয়নি; সেগুলো বাদ দিয়ে আবার চেষ্টা করুন।')]);
                }
            }

            foreach ($items as $wish) {
                if ($action === 'delete') {
                    AuditLog::record('wish.deleted', $request->user()->id, Wish::class, $wish->id, ['bulk' => true]);
                    $wish->delete();
                } elseif ($action === 'approve') {
                    $wish->update(['status' => 'open', 'review_note' => null]);
                    AuditLog::record('wish.approved', $request->user()->id, Wish::class, $wish->id, ['note' => null, 'bulk' => true]);
                } else {
                    $reason = $note !== '' ? $note : __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়');
                    $wish->update(['status' => 'rejected', 'review_note' => $reason]);
                    AuditLog::record('wish.rejected', $request->user()->id, Wish::class, $wish->id, ['note' => $reason, 'bulk' => true]);
                }
            }

            return $items;
        });

        if ($action !== 'delete') {
            foreach ($wishes as $wish) {
                if ($action === 'approve') {
                    $this->notify($wish, __t('আপনার চাওয়া প্রকাশিত হয়েছে'), __t('আপনার উইশলিস্ট যাচাই করে প্রকাশ করা হয়েছে।'), 'check_circle');
                } else {
                    $reason = $note !== '' ? $note : __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়');
                    $this->notify($wish, __t('আপনার চাওয়া প্রকাশ করা যায়নি'), __t('কারণ: ').$reason, 'info');
                }
            }
        }

        $label = match ($action) {
            'approve' => __t('প্রকাশ করা হয়েছে'),
            'reject' => __t('প্রত্যাখ্যান করা হয়েছে'),
            default => __t('মুছে ফেলা হয়েছে'),
        };
        return back()->with('status', __t(':countটি উইশ :action।', [':count' => $wishes->count(), ':action' => $label]));
    }

    public function reject(Request $request, Wish $wish)
    {
        // Pending request প্রত্যাখ্যানের পাশাপাশি live request-ও নিরাপত্তা কারণে নামানো যাবে;
        // matched/fulfilled handover-এ মডারেশন status পরিবর্তন করা যাবে না।
        abort_unless(in_array($wish->status, ['pending', 'open'], true), 409);
        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);

        if (setting_bool('wishes.review_note_required', true) && blank($data['note'] ?? null)) {
            return back()->withErrors(['note' => __t('প্রত্যাখ্যানের কারণ লিখুন — সদস্য এটি দেখতে পাবেন।')]);
        }

        $note = $data['note'] ?? __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়');
        $wish->update(['status' => 'rejected', 'review_note' => $note]);
        AuditLog::record('wish.rejected', $request->user()->id, Wish::class, $wish->id, ['note' => $note]);
        $this->notify($wish, __t('আপনার চাওয়া প্রকাশ করা যায়নি'), __t('কারণ: ') . $note, 'info');

        return back()->with('status', __t('উইশলিস্ট প্রত্যাখ্যান করে সদস্যকে জানানো হয়েছে।'));
    }

    public function update(Request $request, Wish $wish)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'story' => ['required', 'string', 'min:20', 'max:2000'],
            'urgency' => ['required', 'in:normal,urgent,medical'],
        ]);
        $wish->update($data);
        AuditLog::record('wish.moderator_edited', $request->user()->id, Wish::class, $wish->id);
        return back()->with('status', __t('উইশলিস্ট সম্পাদনা সংরক্ষিত হয়েছে।'));
    }

    public function destroy(Request $request, Wish $wish)
    {
        $activeHandover = $wish->handovers()
            ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])
            ->exists();

        if ($activeHandover) {
            return back()->withErrors(['wish' => __t('এই চাওয়ার জন্য হস্তান্তর চলমান। আগে হস্তান্তরটি শেষ বা বাতিল করুন।')]);
        }

        AuditLog::record('wish.deleted', $request->user()->id, Wish::class, $wish->id);
        $wish->delete();
        return back()->with('status', __t('উইশলিস্ট মুছে ফেলা হয়েছে।'));
    }

    private function notify(Wish $wish, string $title, string $body, string $icon): void
    {
        Notifier::send(
            $wish->requester,
            new HibaNotice($title, $body, $icon, route('wishes.show', $wish), Notifier::TYPE_REQUEST),
            Notifier::TYPE_REQUEST,
        );
    }
}
