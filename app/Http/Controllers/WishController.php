<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\Handover;
use App\Models\HandoverMessage;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'urgency' => ['nullable', 'in:normal,urgent,medical'],
            'category' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'integer', 'exists:districts,id'],
            'sort' => ['nullable', 'in:recent,urgent'],
        ]);

        $query = Wish::query()
            ->whereIn('status', ['open', 'matched'])
            ->with(['category', 'district', 'requester'])
            ->when(filled($filters['q'] ?? null), function ($q) use ($filters) {
                $needle = '%' . trim($filters['q']) . '%';
                $q->where(fn ($w) => $w->where('title', 'like', $needle)->orWhere('story', 'like', $needle));
            })
            ->when(filled($filters['urgency'] ?? null), fn ($q) => $q->where('urgency', $filters['urgency']))
            ->when(filled($filters['category'] ?? null), fn ($q) => $q->whereHas('category', fn ($w) => $w->where('slug', $filters['category'])))
            ->when(filled($filters['district'] ?? null), fn ($q) => $q->where('district_id', (int) $filters['district']));

        if (($filters['sort'] ?? 'recent') === 'urgent') {
            $query->orderByRaw("CASE urgency WHEN 'medical' THEN 0 WHEN 'urgent' THEN 1 ELSE 2 END");
        }

        $wishes = $query->latest()->paginate(12)->withQueryString();

        return view('public.wishes', [
            'title' => __t('কমিউনিটি উইশলিস্ট — হীবা'),
            'activeNav' => 'wishes.index',
            'wishes' => $wishes,
            'categories' => Category::active()->orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, Wish $wish)
    {
        $isPublic = in_array($wish->status, ['open', 'matched'], true);
        $canReview = $request->user()?->can('wishes.moderate') ?? false;
        $canEdit = $request->user()?->can('wishes.edit') ?? false;
        abort_unless($isPublic || $request->user()?->id === $wish->requester_id || $canReview || $canEdit, 404);

        return view('public.wish-show', [
            'title' => $wish->title.__t(' — হীবা'),
            'wish' => $wish->load(['category', 'district', 'requester']),
        ]);
    }

    public function create()
    {
        return view('member.wish-create', [
            'title' => __t('মর্যাদাপূর্ণ চাওয়া — হীবা'),
            'heading' => __t('চাওয়া জানান'),
            'subheading' => __t('প্রয়োজনটা গোপন রেখে সহায়তা চান'),
            'categories' => Category::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'divisions' => \App\Models\Division::orderBy('name_bn')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'story' => ['required', 'string', 'min:20', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'urgency' => ['required', 'in:normal,urgent,medical'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'union_id' => ['nullable', 'exists:unions,id'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
            'is_anonymous' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        // v18 — ছবি (কোয়ালিটি ঠিক রেখে ছোট করে) + থাম্বনেইল
        $paths = [];
        $optimizer = app(\App\Services\Media\ImageOptimizer::class);
        foreach (array_slice($request->file('photos') ?? [], 0, 3) as $file) {
            if ($file && $file->isValid()) {
                [$path] = $optimizer->store($file, 'wishes');
                if ($path) {
                    $paths[] = $path;
                }
            }
        }
        unset($data['photos']);
        if ($paths) {
            $data['photos'] = $paths;
            $data['thumb_path'] = \App\Support\ImageThumb::make($paths[0], 640);
        }

        $autoApprove = setting_bool('wishes.auto_approve', false);
        $wish = Wish::create($data + [
            'requester_id' => $request->user()->id,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => $autoApprove ? 'open' : 'pending',
        ]);

        return redirect()->route('wishes.show', $wish)
            ->with('status', $autoApprove
                ? __t('আপনার চাওয়া প্রকাশিত হয়েছে। নিরাপত্তার জন্য পরিচয় গোপন রাখার অপশন ব্যবহার করতে পারেন।')
                : __t('আপনার চাওয়া জমা হয়েছে। মডারেটর যাচাই করলে এটি প্রকাশিত হবে।'));
    }

    public function edit(Request $request, Wish $wish)
    {
        $this->authorizeWishEditor($request, $wish);
        $this->ensureWishEditable($wish);

        return view('member.wish-edit', [
            'title' => __t('উইশলিস্ট সম্পাদনা — হীবা'),
            'wish' => $wish->load(['category', 'district']),
            'categories' => Category::active()->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'divisions' => \App\Models\Division::orderBy('name_bn')->get(),
        ]);
    }

    public function update(Request $request, Wish $wish)
    {
        $this->authorizeWishEditor($request, $wish);
        $this->ensureWishEditable($wish);

        $data = $request->validate([
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'story' => ['required', 'string', 'min:20', 'max:2000'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'urgency' => ['required', 'in:normal,urgent,medical'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'division_id' => ['nullable', 'exists:divisions,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'union_id' => ['nullable', 'exists:unions,id'],
            'is_anonymous' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $paths = is_array($wish->photos) ? $wish->photos : [];
        $optimizer = app(\App\Services\Media\ImageOptimizer::class);
        foreach (array_slice($request->file('photos') ?? [], 0, max(0, 3 - count($paths))) as $file) {
            if ($file && $file->isValid()) {
                [$path] = $optimizer->store($file, 'wishes');
                if ($path) {
                    $paths[] = $path;
                }
            }
        }
        unset($data['photos']);
        if ($paths !== []) {
            $data['photos'] = array_slice($paths, 0, 3);
            $data['thumb_path'] = \App\Support\ImageThumb::make($data['photos'][0], 640);
        }

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['status'] = setting_bool('wishes.auto_approve', false) ? 'open' : 'pending';
        $data['review_note'] = null;
        $wish->update($data);

        \App\Models\AuditLog::record('wish.edited', $request->user()->id, Wish::class, $wish->id);

        return redirect()->route('wishes.show', $wish)->with('status', $wish->status === 'pending'
            ? __t('পরিবর্তন জমা হয়েছে। মডারেটর যাচাই না করা পর্যন্ত চাওয়াটি প্রকাশিত হবে না।')
            : __t('উইশলিস্ট হালনাগাদ হয়েছে।'));
    }

    private function authorizeWishEditor(Request $request, Wish $wish): void
    {
        $user = $request->user();
        abort_unless($user && ($user->id === $wish->requester_id || $user->can('wishes.edit')), 403);
    }

    private function ensureWishEditable(Wish $wish): void
    {
        abort_unless(in_array($wish->status, ['pending', 'open', 'rejected'], true), 409, __t('এই চাওয়ার সাথে ম্যাচ বা হস্তান্তর শুরু হয়েছে—এখন আর সম্পাদনা করা যাবে না।'));
    }

    /** দাতা হিসেবে নিজের অনুমোদিত উপহার দিয়ে খোলা চাওয়াটি পূরণ করতে প্রস্তাব দিন */
    public function match(Request $request, \App\Models\Listing $listing)
    {
        $user = $request->user();
        abort_unless($listing->donor_id === $user->id || $user->can('listings.edit'), 403);
        abort_unless($listing->status === 'approved', 404);

        return view('member.wish-match', [
            'title' => __t('চাওয়ার সাথে মিল — হীবা'),
            'heading' => __t('চাওয়ার সাথে মিল'),
            'subheading' => __t('প্রস্তাবটি পর্যালোচনা করে পাঠান'),
            'listing' => $listing->load('category', 'district'),
            'wishes' => Wish::where('status', 'open')
                ->where(fn ($q) => $q->where('category_id', $listing->category_id)
                    ->orWhere('district_id', $listing->district_id))
                ->with(['district', 'requester'])
                ->latest()->take(12)->get(),
        ]);
    }

    /** দাতা তাঁর approved listing দিয়ে wish requester-কে একটি offer/chat thread পাঠান */
    public function acceptMatch(Request $request, \App\Models\Listing $listing)
    {
        abort_if(! setting_bool('features.handovers', true), 423, __t('নতুন হস্তান্তর সাময়িকভাবে বন্ধ।'));
        abort_unless($listing->donor_id === $request->user()->id, 403);
        abort_unless($listing->status === 'approved', 409, __t('এই উপহারটি আর প্রস্তাবের জন্য খোলা নেই।'));

        $data = $request->validate([
            'wish_id' => ['required', 'exists:wishes,id'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
        ]);

        $wish = Wish::whereKey($data['wish_id'])->where('status', 'open')->firstOrFail();
        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($wish, $listing, $request, $data) {
            $lockedWish = Wish::whereKey($wish->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedWish->status === 'open', 409, __t('এই চাওয়াটি ইতিমধ্যে অন্য প্রস্তাবের সাথে মিলে গেছে।'));

            $handover = Handover::create([
                'listing_id' => $listing->id,
                'wish_id' => $lockedWish->id,
                'donor_id' => $request->user()->id,
                'recipient_id' => $lockedWish->requester_id,
                'safe_hub_id' => $data['safe_hub_id'],
                'status' => 'pending_acceptance',
                'scheduled_at' => null,
                'coordination_note' => __t('আমি আপনার চাওয়ার জন্য এই উপহারটি দিতে চাই: ') . $listing->title,
            ]);
            HandoverMessage::create([
                'handover_id' => $handover->id,
                'sender_id' => $request->user()->id,
                'body' => __t('আমি আপনার চাওয়ার জন্য এই উপহারটি দিতে চাই: ') . $listing->title,
            ]);

            $listing->update(['status' => 'reserved']);
            $lockedWish->update(['status' => 'matched']);

            return $handover;
        });

        $this->clearUnreadCounts($handover);

        \App\Services\Notify\Notifier::send(
            $wish->requester,
            new \App\Notifications\HibaNotice(
                __t('আপনার চাওয়ার জন্য উপহারের প্রস্তাব এসেছে'),
                $request->user()->name . __t(' আপনার চাওয়া “') . $wish->title . __t('” পূরণ করতে “') . $listing->title . __t('” দিতে চান।'),
                'volunteer_activism',
                route('handovers.show', $handover),
                \App\Services\Notify\Notifier::TYPE_REQUEST,
            ),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        );

        return redirect()->route('handovers.show', $handover)
            ->with('status', __t('প্রস্তাব ও চ্যাট পাঠানো হয়েছে। রেফারেন্স ') . $handover->reference_code);
    }

    /** উইশলিস্টে সরাসরি সাহায্যের প্রস্তাব—চ্যাট thread ও প্রথম বার্তা তৈরি হয় */
    public function offer(Request $request, Wish $wish)
    {
        abort_if(! setting_bool('features.handovers', true), 423, __t('নতুন হস্তান্তর সাময়িকভাবে বন্ধ।'));
        $data = $request->validate(['message' => ['required', 'string', 'min:10', 'max:500']]);
        $donor = $request->user();
        abort_if($donor->id === $wish->requester_id, 403);

        $handover = \Illuminate\Support\Facades\DB::transaction(function () use ($wish, $donor, $data) {
            $lockedWish = Wish::whereKey($wish->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedWish->status === 'open', 409, __t('এই চাওয়াটি আর নতুন প্রস্তাব নিচ্ছে না।'));

            $handover = Handover::create([
                'wish_id' => $lockedWish->id,
                'donor_id' => $donor->id,
                'recipient_id' => $lockedWish->requester_id,
                'status' => 'pending_acceptance',
                'coordination_note' => $data['message'],
            ]);
            HandoverMessage::create([
                'handover_id' => $handover->id,
                'sender_id' => $donor->id,
                'body' => $data['message'],
            ]);
            $lockedWish->update(['status' => 'matched']);

            return $handover;
        });

        $this->clearUnreadCounts($handover);

        \App\Services\Notify\Notifier::send(
            $wish->requester,
            new \App\Notifications\HibaNotice(
                __t('আপনার চাওয়ার জন্য সহায়তার প্রস্তাব এসেছে'),
                $donor->name . __t(' আপনার “') . $wish->title . __t('” চাওয়ায় একটি প্রস্তাব পাঠিয়েছেন।'),
                'volunteer_activism',
                route('handovers.show', $handover),
                \App\Services\Notify\Notifier::TYPE_REQUEST,
            ),
            \App\Services\Notify\Notifier::TYPE_REQUEST,
        );

        return redirect()->route('handovers.show', $handover)
            ->with('status', __t('প্রস্তাব পাঠানো হয়েছে। এখন এই পাতায় দুজনেই বার্তা আদান-প্রদান করতে পারবেন।'));
    }


    private function clearUnreadCounts(Handover $handover): void
    {
        foreach (array_filter([$handover->donor_id, $handover->recipient_id]) as $userId) {
            \Illuminate\Support\Facades\Cache::forget('hiba.msgcounts.' . $userId);
        }
    }

}
