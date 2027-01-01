<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Handover;
use App\Models\Listing;
use App\Models\ListingReview;
use App\Models\SafeHub;
use App\Notifications\HibaNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * অ্যাডমিন/মোডারেটর: প্রতিটি উপহার যাচাই, সম্পাদনা (সংশোধন) ও অনুমোদন।
 * প্রতিটি সিদ্ধান্ত listing_reviews-এ ইতিহাস হিসেবে থাকে, দাতাকে নোটিফিকেশন যায়।
 */
class ListingReviewController extends Controller
{
    /** মডারেশন কিউ — পেন্ডিং, সংশোধন চাওয়া, সাম্প্রতিক সিদ্ধান্ত */
    public function queue(Request $request)
    {
        $tab = in_array($request->query('tab'), ['pending', 'changes', 'approved', 'rejected', 'all'], true)
            ? $request->query('tab') : 'pending';
        $search = trim((string) $request->query('q', ''));

        $query = Listing::with(['donor', 'category', 'district', 'hub'])
            ->withCount(['handovers as active_handovers_count' => fn ($q) => $q->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])])
            ->when($tab !== 'all', fn ($q) => $q->where('status', $tab === 'changes' ? 'changes_requested' : $tab))
            ->when($search !== '', fn ($q) => $q->where(function ($where) use ($search) {
                $where->where('title', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhereHas('donor', fn ($donor) => $donor->where('name', 'like', '%'.$search.'%'));
            }))
            ->latest();

        return view('admin.review-queue', [
            'title' => __t('মডারেশন কিউ — হীবা'),
            'activeNav' => 'admin.review.queue',
            'tab' => $tab,
            'search' => $search,
            'listings' => $query->paginate(15)->withQueryString(),
            'counts' => [
                'pending' => Listing::where('status', 'pending')->count(),
                'changes' => Listing::where('status', 'changes_requested')->count(),
                'approved' => Listing::where('status', 'approved')->count(),
                'rejected' => Listing::where('status', 'rejected')->count(),
            ],
        ]);
    }

    /** বর্তমান পাতার নির্বাচিত অপেক্ষমাণ উপহার একসাথে অনুমোদন। */
    public function bulkApprove(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:listings,id'],
        ]);
        $ids = array_map('intval', $data['ids']);
        $listings = Listing::whereIn('id', $ids)->where('status', 'pending')->get();
        if ($listings->count() !== count($ids)) {
            return back()->withErrors(['ids' => __t('শুধু অপেক্ষমাণ উপহারই একসাথে অনুমোদন করা যাবে। তালিকাটি রিফ্রেশ করে আবার চেষ্টা করুন।')]);
        }

        DB::transaction(function () use ($listings, $request) {
            foreach ($listings as $listing) {
                $this->record($listing, 'approved', $request);
                $listing->update([
                    'status' => 'approved', 'approved_at' => now(), 'rejection_reason' => null,
                    'review_note' => null, 'changes_requested_at' => null,
                ]);
            }
        });

        foreach ($listings as $listing) {
            $this->notify($listing, __t('উপহার অনুমোদিত হয়েছে'), __t('আপনার "').$listing->title.__t('" উপহারটি যাচাই করে অনুমোদিত হয়েছে। এখন সবাই এটি দেখতে পাবে।'), 'check_circle');
        }

        return back()->with('status', __t(':countটি উপহার অনুমোদন করা হয়েছে।', [':count' => $listings->count()]));
    }

    /** বর্তমান ফিল্টার/পাতা থেকে নির্বাচিত উপহার একসাথে নিরাপদে moderate করা। */
    public function bulkModerate(Request $request)
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject,delete'],
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:listings,id'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $ids = array_map('intval', $data['ids']);
        $action = $data['action'];
        $note = trim((string) ($data['note'] ?? ''));

        if ($action === 'delete') {
            abort_unless($request->user()->can('listings.edit'), 403);
        }
        if ($action === 'reject' && setting_bool('listings.review_note_required', true) && $note === '') {
            throw ValidationException::withMessages(['note' => __t('একসাথে প্রত্যাখ্যানের জন্য কারণ লিখুন।')]);
        }

        $listings = DB::transaction(function () use ($ids, $action, $note, $request) {
            $items = Listing::whereIn('id', $ids)->lockForUpdate()->get();
            if ($items->count() !== count($ids)) {
                throw ValidationException::withMessages(['ids' => __t('কিছু উপহার আর পাওয়া যাচ্ছে না। তালিকাটি রিফ্রেশ করে আবার চেষ্টা করুন।')]);
            }

            $allowedStatuses = match ($action) {
                'approve' => ['pending', 'changes_requested', 'rejected'],
                'reject' => ['pending', 'changes_requested', 'approved'],
                default => array_keys(Listing::STATUSES),
            };
            if ($items->contains(fn ($listing) => ! in_array($listing->status, $allowedStatuses, true))) {
                throw ValidationException::withMessages(['ids' => __t('নির্বাচিত উপহারের কিছুতে এই কাজটি করা যাবে না। কোনো পরিবর্তন হয়নি; তালিকা রিফ্রেশ করে উপযুক্ত উপহার বাছুন।')]);
            }

            $activeHandover = Handover::whereIn('listing_id', $ids)
                ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])
                ->exists();
            if ($activeHandover || $items->contains(fn ($listing) => in_array($listing->status, ['reserved', 'handed_over'], true))) {
                throw ValidationException::withMessages(['ids' => __t('নির্বাচিত উপহারের মধ্যে চলমান বা সম্পন্ন হস্তান্তর আছে। কোনো পরিবর্তন হয়নি; সেগুলো বাদ দিয়ে আবার চেষ্টা করুন।')]);
            }

            foreach ($items as $listing) {
                if ($action === 'delete') {
                    AuditLog::record('listing.deleted', $request->user()->id, Listing::class, $listing->id, ['bulk' => true]);
                    $listing->delete();
                } elseif ($action === 'approve') {
                    $this->record($listing, 'approved', $request);
                    $listing->update([
                        'status' => 'approved', 'approved_at' => now(), 'rejection_reason' => null,
                        'review_note' => null, 'changes_requested_at' => null,
                    ]);
                } else {
                    $reason = $note !== '' ? $note : __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়');
                    $this->record($listing, 'rejected', $request, $note !== '' ? $note : null);
                    $listing->update(['status' => 'rejected', 'rejection_reason' => $reason, 'review_note' => $note !== '' ? $note : null]);
                }
            }

            return $items;
        });

        if ($action !== 'delete') {
            foreach ($listings as $listing) {
                if ($action === 'approve') {
                    $this->notify($listing, __t('উপহার অনুমোদিত হয়েছে'), __t('আপনার "').$listing->title.__t('" উপহারটি যাচাই করে অনুমোদিত হয়েছে। এখন সবাই এটি দেখতে পাবে।'), 'check_circle');
                } else {
                    $reason = $note !== '' ? $note : __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়');
                    $this->notify($listing, __t('উপহার প্রত্যাখ্যাত হয়েছে'), __t('কারণ: ').$reason, 'cancel');
                }
            }
        }

        $label = match ($action) {
            'approve' => __t('অনুমোদন করা হয়েছে'),
            'reject' => __t('প্রত্যাখ্যান করা হয়েছে'),
            default => __t('মুছে ফেলা হয়েছে'),
        };
        return back()->with('status', __t(':countটি উপহার :action।', [':count' => $listings->count(), ':action' => $label]));
    }

    /** একটি উপহারের পূর্ণ পর্যালোচনা পাতা — অনুমোদন / সংশোধন চাওয়া / প্রত্যাখ্যান / সম্পাদনা */
    public function show(Listing $listing)
    {
        return view('admin.review-listing', [
            'title' => __t('পর্যালোচনা — ').$listing->title,
            'activeNav' => 'admin.review.queue',
            'listing' => $listing->load(['donor', 'category', 'district', 'preferredHub']),
            'quantityUnits' => array_values(array_unique([...\App\Support\GiftQuantityUnits::all(), $listing->quantity_unit])),
            'categories' => Category::orderBy('name_bn')->get(),
            'hubs' => SafeHub::orderBy('name_bn')->get(),
            'history' => $listing->reviews()->with('reviewer')->latest()->get(),
        ]);
    }

    public function approve(Request $request, Listing $listing)
    {
        $this->record($listing, 'approved', $request);

        $listing->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejection_reason' => null,
            'review_note' => $request->input('note'),
            'changes_requested_at' => null,
        ]);

        $this->notify($listing, __t('উপহার অনুমোদিত হয়েছে'), __t('আপনার "').$listing->title.__t('" উপহারটি যাচাই করে অনুমোদিত হয়েছে। এখন সবাই এটি দেখতে পাবে।'), 'check_circle');

        return back()->with('status', __t('উপহারটি অনুমোদিত হয়েছে।'));
    }

    public function reject(Request $request, Listing $listing)
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);

        if (setting_bool('listings.review_note_required', true) && blank($data['note'] ?? null)) {
            return back()->withErrors(['note' => __t('প্রত্যাখ্যানের কারণ লিখুন — দাতা এটি দেখতে পাবেন।')]);
        }

        $this->record($listing, 'rejected', $request, $data['note'] ?? null);

        $listing->update([
            'status' => 'rejected',
            'rejection_reason' => $data['note'] ?? __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়'),
            'review_note' => $data['note'] ?? null,
        ]);

        $this->notify($listing, __t('উপহার প্রত্যাখ্যাত হয়েছে'), __t('কারণ: ').($data['note'] ?? __t('নীতিমালার সাথে সামঞ্জস্যপূর্ণ নয়')), 'cancel');

        return back()->with('status', __t('উপহারটি প্রত্যাখ্যাত হয়েছে ও দাতাকে জানানো হয়েছে।'));
    }

    public function requestChanges(Request $request, Listing $listing)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:1000']]);

        $this->record($listing, 'changes_requested', $request, $data['note']);

        $listing->update([
            'status' => 'changes_requested',
            'review_note' => $data['note'],
            'changes_requested_at' => now(),
        ]);

        $this->notify($listing, __t('উপহারে সংশোধন প্রয়োজন'), $data['note'], 'edit_note');

        return back()->with('status', __t('সংশোধনের অনুরোধ দাতাকে পাঠানো হয়েছে।'));
    }

    /** অ্যাডমিন নিজেই লিস্টিং সংশোধন করবেন */
    public function update(Request $request, Listing $listing)
    {
        abort_unless($request->user()->can('listings.edit'), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[\pL\pM\pN]+(?:-[\pL\pM\pN]+)*$/u', Rule::unique('listings', 'slug')->ignore($listing->id)],
            'description' => ['required', 'string', 'max:4000'],
            'category_id' => ['required', 'exists:categories,id'],
            'condition' => ['required', 'in:'.implode(',', array_keys(Listing::CONDITIONS))],
            'preferred_hub_id' => ['nullable', 'exists:safe_hubs,id'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $hasReservedQuantity = $listing->handovers()->where('quantity_reserved', true)->exists();
        if (array_key_exists('quantity', $data) && $data['quantity'] !== null) {
            $unitChanged = isset($data['quantity_unit']) && $data['quantity_unit'] !== $listing->quantity_unit;
            $partialChanged = array_key_exists('allow_partial', $request->all()) && $request->boolean('allow_partial') !== (bool) $listing->allow_partial;
            $quantityChanged = (int) round((float) $data['quantity'] * 1000) !== (int) round((float) $listing->quantity_total * 1000);
            abort_if($hasReservedQuantity && ($quantityChanged || $unitChanged || $partialChanged), 409, __t('কোনো পরিমাণ ইতিমধ্যে reserve হলে পরিমাণ, একক বা ভাগ করার নিয়ম বদলানো যাবে না।'));
            $data['quantity_total'] = $data['quantity'];
            $data['quantity_available'] = $hasReservedQuantity ? $listing->quantity_available : $data['quantity'];
        }
        unset($data['quantity']);
        $data['quantity_unit'] = $data['quantity_unit'] ?? $listing->quantity_unit;
        $data['allow_partial'] = array_key_exists('allow_partial', $request->all()) ? $request->boolean('allow_partial') : $listing->allow_partial;

        $requestedSlug = trim((string) ($data['slug'] ?? ''));
        // প্রকাশিত গিফটের পুরোনো public link অকারণে ভেঙে না দিয়ে, review অবস্থায় slug সম্পাদনা করা যায়।
        $data['slug'] = $listing->status === 'approved'
            ? $listing->slug
            : Listing::uniqueSlug($requestedSlug !== '' ? $requestedSlug : $data['title'], $listing->id);

        $changes = [];
        foreach ($data as $field => $value) {
            if ($field === 'is_featured') {
                continue;
            }
            if ((string) $listing->{$field} !== (string) $value) {
                $changes[$field] = ['from' => $listing->{$field}, 'to' => $value];
            }
        }

        $listing->update($data + ['is_featured' => $request->boolean('is_featured')]);

        if ($changes) {
            $this->record($listing, 'edited', $request, $request->input('note'), $changes);
            $this->notify($listing, __t('উপহারের তথ্য সম্পাদিত হয়েছে'), __t('প্রশাসন আপনার উপহারের কিছু তথ্য সংশোধন করেছেন।'), 'edit');
        }

        return redirect()->route('admin.review.show', $listing->fresh())->with('status', __t('উপহারের তথ্য সংরক্ষিত হয়েছে।'));
    }

    public function destroy(Request $request, Listing $listing)
    {
        $activeHandover = Handover::where('listing_id', $listing->id)
            ->whereIn('status', ['pending_acceptance', 'scheduled', 'at_hub', 'in_progress'])
            ->exists();

        if ($activeHandover || in_array($listing->status, ['reserved', 'handed_over'], true)) {
            return back()->withErrors(['listing' => __t('চলমান বা সম্পন্ন হস্তান্তরের উপহার মুছতে পারবেন না। আগে হস্তান্তরটি শেষ বা বাতিল করুন।')]);
        }

        AuditLog::record('listing.deleted', $request->user()->id, Listing::class, $listing->id);
        $listing->delete();

        $tab = in_array($request->input('tab'), ['pending', 'changes', 'approved', 'rejected', 'all'], true)
            ? $request->input('tab') : 'pending';
        $search = mb_substr(trim((string) $request->input('q', '')), 0, 100);
        $query = ['tab' => $tab];
        if ($search !== '') $query['q'] = $search;

        return redirect()->route('admin.review.queue', $query)->with('status', __t('উপহার তালিকাটি মুছে ফেলা হয়েছে।'));
    }

    public function toggleFeatured(Request $request, Listing $listing)
    {
        $listing->update(['is_featured' => ! $listing->is_featured]);
        $this->record($listing, $listing->is_featured ? 'featured' : 'unfeatured', $request);

        return back()->with('status', $listing->is_featured ? __t('নির্বাচিত উপহারে যোগ হয়েছে।') : __t('নির্বাচিত তালিকা থেকে সরানো হয়েছে।'));
    }

    private function record(Listing $listing, string $action, Request $request, ?string $note = null, array $changes = []): ListingReview
    {
        AuditLog::record('listing.'.$action, $request->user()->id, Listing::class, $listing->id, ['note' => $note]);

        return ListingReview::create([
            'listing_id' => $listing->id,
            'reviewer_id' => $request->user()->id,
            'action' => $action,
            'note' => $note,
            'changes' => $changes ?: null,
        ]);
    }

    private function notify(Listing $listing, string $title, string $body, string $icon): void
    {
        \App\Services\Notify\Notifier::send(
            $listing->donor,
            new HibaNotice($title, $body, $icon, route('listings.show', $listing), \App\Services\Notify\Notifier::TYPE_LISTING),
            \App\Services\Notify\Notifier::TYPE_LISTING,
        );
    }
}
