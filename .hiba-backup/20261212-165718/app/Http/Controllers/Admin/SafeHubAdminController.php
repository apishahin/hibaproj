<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\SafeHub;
use App\Models\Upazila;
use App\Models\User;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * v21 — অ্যাডমিন প্যানেল থেকে সেফ হাব যোগ/সম্পাদনা।
 * ছবি অপটিমাইজার দিয়ে ছোট করা হয় (v18-এর নিয়মেই), খোলার দিন ও সুবিধাগুলো JSON-এ থাকে।
 */
class SafeHubAdminController extends Controller
{
    public function index()
    {
        return view('admin.hubs', [
            'title' => __t('সেফ হাব ব্যবস্থাপনা — হীবা'),
            'activeNav' => 'admin.hubs',
            'hubs' => SafeHub::with(['district', 'mediator'])->withCount('handovers')->orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(['id', 'name_bn']),
            'mediators' => User::role('mediator')->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** রুটে হাবের slug বা id — দুটোই চলবে */
    protected function resolveHub(string|int|null $key): ?SafeHub
    {
        if (blank($key)) {
            return null;
        }

        return SafeHub::where('slug', $key)->orWhere('id', (int) $key)->firstOrFail();
    }

    public function edit(string|int|null $hub = null)
    {
        $hub = $this->resolveHub($hub);

        return view('admin.hub-form', [
            'title' => ($hub ? __t('হাব সম্পাদনা') : __t('নতুন হাব')).__t(' — হীবা'),
            'activeNav' => 'admin.hubs',
            'hub' => $hub ?? new SafeHub(['is_active' => true, 'max_daily_capacity' => 10, 'authorized_tables' => 4]),
            'districts' => District::orderBy('name_bn')->get(['id', 'name_bn']),
            'upazilas' => $hub?->district_id
                ? Upazila::where('district_id', $hub->district_id)->orderBy('name_bn')->get(['id', 'name_bn'])
                : collect(),
            'mediators' => User::role('mediator')->orderBy('name')->get(['id', 'name']),
            'amenities' => SafeHub::AMENITIES,
        ]);
    }

    public function store(Request $request, string|int|null $hub = null)
    {
        $hub = $this->resolveHub($hub) ?? new SafeHub();

        $data = $request->validate([
            'name_bn' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'address_bn' => ['nullable', 'string', 'max:255'],
            'address_landmark_bn' => ['nullable', 'string', 'max:120'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'upazila_id' => ['nullable', 'exists:upazilas,id'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['nullable', 'string', 'max:20'],
            'contact_note' => ['nullable', 'string', 'max:190'],
            'operating_hours' => ['nullable', 'string', 'max:60'],
            'opens_at' => ['nullable'],
            'closes_at' => ['nullable'],
            'max_daily_capacity' => ['nullable', 'integer', 'min:1', 'max:500'],
            'authorized_tables' => ['nullable', 'integer', 'min:0', 'max:50'],
            'assigned_mediator_id' => ['nullable', 'exists:users,id'],
            'summary_bn' => ['nullable', 'string', 'max:1200'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'open_days' => ['nullable', 'array'],
            'open_days.*' => ['in:sat,sun,mon,tue,wed,thu,fri'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['in:'.implode(',', array_keys(SafeHub::AMENITIES))],
        ], [], ['name_bn' => __t('হাবের নাম')]);

        // সেটিংস পেজ থেকে না-পাঠানো চেকবক্স = বন্ধ
        $data['open_days'] = $request->input('open_days', []);
        $data['amenities'] = $request->input('amenities', []);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['has_canopy'] = $request->boolean('has_canopy');
        $data['is_step_free'] = $request->boolean('is_step_free');
        $data['has_wheelchair_access'] = $request->boolean('has_wheelchair_access');
        $data['has_cctv_coverage'] = $request->boolean('has_cctv_coverage');
        $data['daylight_rating_pct'] = (int) $request->input('daylight_rating_pct', 70);
        $data['safety_audit_score'] = (float) $request->input('safety_audit_score', 0);

        // খালি স্ট্রিং → null, যাতে ডাটাবেস পরিষ্কার থাকে
        foreach (['name_en', 'address_bn', 'address_landmark_bn', 'latitude', 'longitude', 'operating_hours', 'opens_at', 'closes_at', 'summary_bn', 'phone', 'contact_note'] as $key) {
            if (array_key_exists($key, $data) && $data[$key] === '') {
                $data[$key] = null;
            }
        }

        if (! $hub->exists) {
            $data['slug'] = $this->uniqueSlug($data['name_bn']);
        }

        // ফাইল ফিল্ড নিজে কখনোই মডেলে যাবে না — শুধু অপটিমাইজ করা পাথ
        unset($data['cover']);

        if ($file = $request->file('cover')) {
            [$path] = app(ImageOptimizer::class)->store($file, 'hubs');
            $data['cover_path'] = $path;
        }

        $hub->forceFill($data)->save();

        AuditLog::record($hub->wasRecentlyCreated ? 'hub.created' : 'hub.updated', $request->user()->id, SafeHub::class, $hub->id, ['name' => $hub->name_bn]);

        return redirect()->route('admin.hubs')->with('status', __t('হাব সংরক্ষণ হয়েছে: ').$hub->name_bn);
    }

    public function toggle(Request $request, string|int $hub)
    {
        $hub = $this->resolveHub($hub);
        $hub->update(['is_active' => ! $hub->is_active]);
        AuditLog::record('hub.toggled', $request->user()->id, SafeHub::class, $hub->id, ['active' => $hub->is_active]);

        return back()->with('status', $hub->name_bn.($hub->is_active ? __t(' চালু হয়েছে।') : __t(' বন্ধ করা হয়েছে।')));
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'hub';
        $slug = $base;
        $i = 2;
        while (SafeHub::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
