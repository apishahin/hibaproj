<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Settings;
use App\Support\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** ব্র্যান্ডিং — প্রিসেট, রঙ, লোগো আপলোড, রিসেট */
class BrandingController extends Controller
{
    public function index()
    {
        return view('admin.branding-editor', [
            'title' => __t('ব্র্যান্ডিং ও চেহারা — হীবা'),
            'activeNav' => 'admin.branding',
            'presets' => Theme::PRESETS,
            'fields' => Theme::FIELDS,
        ]);
    }

    public function preset(Request $request, string $preset): RedirectResponse
    {
        $values = Theme::presetCss($preset);
        abort_if($values === null, 404);

        foreach ($values as $key => $value) {
            Settings::put($key, $value, 'theme');
        }
        AuditLog::record('theme.preset', $request->user()->id, null, null, ['preset' => $preset]);

        return redirect('/admin/branding-and-appearance')->with('status', __t('প্রিসেট "') . Theme::PRESETS[$preset]['label'] . __t('" প্রয়োগ হয়েছে।'));
    }

    public function logo(Request $request): RedirectResponse
    {
        $request->validate(['logo' => ['required', 'image', 'max:2048']]);
        [$path] = app(\App\Services\Media\ImageOptimizer::class)->store($request->file('logo'), 'branding');
        Settings::put('theme.logo_path', $path, 'theme');
        AuditLog::record('theme.logo', $request->user()->id);

        return redirect('/admin/branding-and-appearance')->with('status', __t('লোগো আপলোড হয়েছে।'));
    }

    public function reset(Request $request): RedirectResponse
    {
        foreach (Theme::FIELDS as $key => $meta) {
            Settings::put($key, $meta['default'], 'theme');
        }
        AuditLog::record('theme.reset', $request->user()->id);

        return redirect('/admin/branding-and-appearance')->with('status', __t('থিম ডিফল্টে ফেরা হয়েছে।'));
    }
}
