<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CommunityProfile;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommunityProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.community-profiles', [
            'title' => __t('কমিউনিটি প্রোফাইল — হীবা'),
            'activeNav' => 'admin.community-profiles',
            'profiles' => CommunityProfile::orderBy('sort_order')->orderBy('name')->paginate(30),
            'visibility' => setting('community.directory_visibility', 'public'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo_path'] = $request->file('photo')?->store('community-profiles', 'public');
        unset($data['photo']);
        $data['is_published'] = $request->boolean('is_published');
        $data['publication_consent'] = true;

        $profile = CommunityProfile::create($data);
        AuditLog::record('community_profile.created', $request->user()->id, CommunityProfile::class, $profile->id, ['published' => $profile->is_published]);

        return redirect()->route('admin.community-profiles')->with('status', __t('প্রোফাইল যোগ করা হয়েছে।'));
    }

    public function update(Request $request, CommunityProfile $profile): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);
        if ($request->boolean('remove_photo') && $profile->photo_path) {
            Storage::disk('public')->delete($profile->photo_path);
            $data['photo_path'] = null;
        }
        if ($request->hasFile('photo')) {
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('community-profiles', 'public');
        }
        $data['is_published'] = $request->boolean('is_published');
        $data['publication_consent'] = true;
        $profile->update($data);
        AuditLog::record('community_profile.updated', $request->user()->id, CommunityProfile::class, $profile->id, ['published' => $profile->is_published]);

        return redirect()->route('admin.community-profiles')->with('status', __t('প্রোফাইল আপডেট হয়েছে।'));
    }

    public function destroy(Request $request, CommunityProfile $profile): RedirectResponse
    {
        $id = $profile->id;
        if ($profile->photo_path) {
            Storage::disk('public')->delete($profile->photo_path);
        }
        $profile->delete();
        AuditLog::record('community_profile.deleted', $request->user()->id, CommunityProfile::class, $id);

        return redirect()->route('admin.community-profiles')->with('status', __t('প্রোফাইল মুছে ফেলা হয়েছে।'));
    }

    public function visibility(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'visibility' => ['required', Rule::in(['public', 'members', 'hidden'])],
        ]);
        Settings::put('community.directory_visibility', $data['visibility'], 'community');
        AuditLog::record('community_directory.visibility', $request->user()->id, null, null, ['visibility' => $data['visibility']]);

        return redirect()->route('admin.community-profiles')->with('status', __t('ডিরেক্টরি প্রকাশনার সেটিংস সংরক্ষিত হয়েছে।'));
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'title' => ['nullable', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1200'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'publication_consent' => ['accepted'],
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
