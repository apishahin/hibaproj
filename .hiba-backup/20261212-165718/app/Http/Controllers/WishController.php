<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\District;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function index(Request $request)
    {
        $wishes = Wish::query()
            ->whereIn('status', ['open', 'matched'])
            ->when($request->query('urgency'), fn ($q, $u) => $q->where('urgency', $u))
            ->when($request->query('category'), fn ($q, $c) => $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->latest()
            ->paginate(9);

        return view('public.wishes', [
            'title' => __t('কমিউনিটি উইশলিস্ট — হীবা'),
            'activeNav' => 'wishes.index',
            'wishes' => $wishes,
            'categories' => Category::active()->get(),
        ]);
    }

    public function show(Wish $wish)
    {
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

        $wish = Wish::create($data + [
            'requester_id' => $request->user()->id,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status' => 'open',
        ]);

        return redirect()->route('wishes.show', $wish)
            ->with('status', __t('আপনার চাওয়া প্রকাশিত হয়েছে। নিরাপত্তার জন্য আপনার পরিচয় গোপন রাখা হয়েছে।'));
    }

    /** দাতা হিসেবে চাওয়ার সাথে মিলে যাওয়া প্রস্তাব পর্যালোচনা (#23) */
    public function match(Request $request, \App\Models\Listing $listing)
    {
        abort_unless($listing->donor_id === $request->user()->id || $request->user()->isAdmin(), 403);

        return view('member.wish-match', [
            'title' => __t('চাওয়ার সাথে মিল — হীবা'),
            'heading' => __t('চাওয়ার সাথে মিল'),
            'subheading' => __t('প্রস্তাবটি পর্যালোচনা করে গ্রহণ করুন'),
            'listing' => $listing->load('category', 'district'),
            'wishes' => Wish::where('status', 'open')
                ->where(fn ($q) => $q->where('category_id', $listing->category_id)
                    ->orWhere('district_id', $listing->district_id))
                ->latest()->take(5)->get(),
        ]);
    }

    /** ম্যাচ গ্রহণ — হস্তান্তর তৈরি হয়, লিস্টিং reserved হয় */
    public function acceptMatch(Request $request, \App\Models\Listing $listing)
    {
        abort_unless($listing->donor_id === $request->user()->id, 403);

        $data = $request->validate([
            'wish_id' => ['required', 'exists:wishes,id'],
            'safe_hub_id' => ['required', 'exists:safe_hubs,id'],
        ]);

        $wish = Wish::findOrFail($data['wish_id']);

        $handover = \App\Models\Handover::create([
            'listing_id' => $listing->id,
            'wish_id' => $wish->id,
            'donor_id' => $request->user()->id,
            'recipient_id' => $wish->requester_id,
            'safe_hub_id' => $data['safe_hub_id'],
            'status' => 'pending_acceptance',
            'scheduled_at' => now()->addDays(3),
        ]);

        $listing->update(['status' => 'reserved']);
        $wish->update(['status' => 'matched']);

        return redirect()->route('handovers.show', $handover)
            ->with('status', __t('ম্যাচ গৃহীত হয়েছে। গ্রহীতার সম্মতির অপেক্ষায় — হস্তান্তর রেফারেন্স ').$handover->reference_code);
    }

    public function offer(Request $request, Wish $wish)
    {
        $request->validate(['message' => ['required', 'string', 'max:500']]);

        $donor = $request->user();
        abort_if($donor->id === $wish->requester_id, 403);

        $listing = \App\Models\Listing::create([
            'donor_id' => $donor->id,
            'category_id' => $wish->category_id ?? \App\Models\Category::query()->value('id'),
            'title' => $wish->title,
            'description' => $request->input('message'),
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'district_id' => $wish->district_id,
            'status' => 'pending',
        ]);

        $wish->update(['status' => 'matched']);

        return redirect()->route('wishes.show', $wish)
            ->with('status', __t('আপনার সহায়তার প্রস্তাব পাঠানো হয়েছে। মধ্যস্থতাকারী শীঘ্রই যোগাযোগ করবেন।'));
    }
}
