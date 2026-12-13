<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\District;
use App\Models\Division;
use App\Models\Union;
use App\Models\Upazila;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** অ্যাডমিন লোকেশন হায়ারার্কি যোগ/সম্পাদন/মুছে ফেলেন — কোড না ছুঁয়ে */
class LocationController extends Controller
{
    public const LEVELS = [
        'division' => Division::class,
        'district' => District::class,
        'upazila' => Upazila::class,
        'union' => Union::class,
    ];

    public function index(Request $request)
    {
        $level = $request->query('level', 'division');
        abort_unless(isset(self::LEVELS[$level]), 404);

        $model = self::LEVELS[$level];
        $query = $model::query();

        match ($level) {
            'district' => $query->with('division'),
            'upazila' => $query->with('district'),
            'union' => $query->with('upazila'),
            default => null,
        };

        if ($search = $request->query('q')) {
            $query->where(fn ($w) => $w->where('name_bn', 'like', "%{$search}%")->orWhere('name_en', 'like', "%{$search}%"));
        }

        return view('admin.locations-manage', [
            'title' => __t('লোকেশন ব্যবস্থাপনা — হীবা'),
            'activeNav' => 'admin.locations',
            'level' => $level,
            'rows' => $query->orderBy('name_bn')->paginate(25)->withQueryString(),
            'divisions' => Division::orderBy('name_bn')->get(),
            'districts' => District::orderBy('name_bn')->get(),
            'upazilas' => Upazila::orderBy('name_bn')->limit(500)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $row = match ($data['level']) {
            'division' => Division::create([
                'name_bn' => $data['name_bn'],
                'name_en' => $data['name_en'],
                'slug' => $this->uniqueSlug(Division::class, $data),
                'is_active' => $request->boolean('is_active', true),
            ]),
            'district' => District::create([
                'division_id' => $data['parent_id'],
                'name_bn' => $data['name_bn'],
                'name_en' => $data['name_en'],
                'slug' => $this->uniqueSlug(District::class, $data),
                'is_active' => $request->boolean('is_active', true),
            ]),
            'upazila' => Upazila::create([
                'district_id' => $data['parent_id'],
                'name_bn' => $data['name_bn'],
                'name_en' => $data['name_en'],
                'is_active' => $request->boolean('is_active', true),
            ]),
            'union' => Union::create([
                'upazila_id' => $data['parent_id'],
                'name_bn' => $data['name_bn'],
                'name_en' => $data['name_en'],
                'type' => $request->input('type', 'union'),
                'is_active' => $request->boolean('is_active', true),
            ]),
        };

        AuditLog::record('location.created', $request->user()->id, get_class($row), $row->id, ['level' => $data['level']]);

        return back()->with('status', $data['name_bn'].__t(' যোগ হয়েছে।'));
    }

    public function toggle(Request $request, string $level, int $id)
    {
        $model = self::LEVELS[$level] ?? null;
        abort_unless($model, 404);

        $row = $model::findOrFail($id);
        $row->update(['is_active' => ! $row->fresh()->is_active]);
        AuditLog::record('location.toggled', $request->user()->id, $model, $row->id, ['is_active' => $row->is_active]);

        return back()->with('status', $row->name_bn.($row->is_active ? __t(' সক্রিয় করা হয়েছে।') : __t(' নিষ্ক্রিয় করা হয়েছে।')));
    }

    public function destroy(Request $request, string $level, int $id)
    {
        $model = self::LEVELS[$level] ?? null;
        abort_unless($model, 404);

        $row = $model::findOrFail($id);
        $name = $row->name_bn;
        $row->delete();
        AuditLog::record('location.deleted', $request->user()->id, $model, $id, ['name' => $name]);

        return back()->with('status', $name.__t(' মুছে ফেলা হয়েছে।'));
    }

    private function validated(Request $request): array
    {
        $level = $request->input('level');

        return $request->validate([
            'level' => ['required', 'in:division,district,upazila,union'],
            'parent_id' => [$level === 'division' ? 'nullable' : 'required', 'integer'],
            'name_bn' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
        ], [
            'parent_id.required' => __t('উপরের স্তরটি বেছে নিন (বিভাগ/জেলা/উপজেলা)।'),
        ]);
    }

    private function uniqueSlug(string $model, array $data): string
    {
        $base = Str::slug($data['name_en']) ?: 'loc-'.Str::random(4);
        $slug = $base;
        $i = 1;

        while ($model::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$i);
        }

        return $slug;
    }
}
