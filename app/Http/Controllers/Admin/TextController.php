<?php

namespace App\Http\Controllers\Admin;

use App\Models\AuditLog;
use App\Support\TextOverrides;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * v25.5 — “সাইটের লেখা” এডিটর (শুধু সুপার-অ্যাডমিন)।
 *
 * এখানে অনুবাদ করা হয় না — বরং সাইটের ডিফল্ট লেখা (বাংলা বাক্য) পছন্দ না হলে
 * সুপার-অ্যাডমিন সেই বাক্যটাই নিজের পছন্দমতো লিখে দিতে পারেন। খালি রাখলে আগের
 * লেখাই ফিরে আসে। সব লেখা একটিমাত্র সেটিংয়ে (lang.overrides) থাকে।
 */
class TextController extends Controller
{
    private function guard(Request $request): void
    {
        abort_unless($request->user()?->hasRole('super-admin'), 403, __t('শুধু সুপার-অ্যাডমিন সাইটের লেখা বদলাতে পারেন।'));
    }

    public function index(Request $request)
    {
        $this->guard($request);

        $q = trim((string) $request->query('q', ''));
        $only = (string) $request->query('only', 'all'); // all | changed | unchanged
        $rows = TextCatalog::search($q);

        $overrides = TextOverrides::all();
        if ($only === 'changed') {
            $rows = array_values(array_filter($rows, fn ($r) => isset($overrides[$r['key']])));
        } elseif ($only === 'unchanged') {
            $rows = array_values(array_filter($rows, fn ($r) => ! isset($overrides[$r['key']])));
        }

        $total = TextCatalog::count();
        $perPage = 100;
        $page = max(1, (int) $request->query('page', 1));
        $pages = max(1, (int) ceil(count($rows) / $perPage));
        $page = min($page, $pages);
        $slice = array_slice($rows, ($page - 1) * $perPage, $perPage);

        return view('admin.site-texts', [
            'activeNav' => 'admin.site-texts',
            'rows' => $slice,
            'overrides' => $overrides,
            'q' => $q,
            'only' => $only,
            'total' => $total,
            'changed' => count($overrides),
            'matched' => count($rows),
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function update(Request $request)
    {
        $this->guard($request);

        $data = $request->validate([
            'texts' => ['array'],
            'texts.*' => ['nullable', 'string', 'max:2000'],
        ], [
            'texts.*.max' => __t('একটি লেখা ২০০০ অক্ষরের মধ্যে হতে হবে।'),
        ]);

        $pairs = [];
        foreach ((array) ($data['texts'] ?? []) as $key => $value) {
            // শুধু সত্যিকারের সাইট-লেখা বদলানো যাবে (নিরাপত্তা: নতুন কী নয়)
            if (! is_string($key) || ! TextCatalog::exists($key)) {
                continue;
            }
            $pairs[$key] = (string) $value;
        }

        $changed = TextOverrides::putMany($pairs);

        AuditLog::record('settings.updated', $request->user()->id, null, null, [
            'group' => 'site_texts',
            'changed' => $changed,
        ]);

        $msg = $changed > 0
            ? __t('লেখা সংরক্ষণ হয়েছে — সাইটে এখনই দেখা যাচ্ছে।')
            : __t('কোনো পরিবর্তন হয়নি।');

        return redirect()->to(url('/admin/site-texts' . ($request->filled('back') ? '?' . $request->input('back') : '')))
            ->with('status', $msg);
    }

    /** একটি বাক্যের আসল লেখা ফিরিয়ে আনা (AJAX/ফর্ম দুটোই) */
    public function reset(Request $request)
    {
        $this->guard($request);

        $key = (string) $request->input('key', '');
        if ($key !== '' && TextCatalog::exists($key)) {
            TextOverrides::forget($key);
            AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'site_texts', 'reset' => true]);
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', __t('আগের লেখা ফিরিয়ে আনা হয়েছে।'));
    }

    /** সব ওভাররাইড মুছে ফেলা */
    public function purge(Request $request)
    {
        $this->guard($request);

        TextOverrides::purge();
        AuditLog::record('settings.updated', $request->user()->id, null, null, ['group' => 'site_texts', 'purged' => true]);

        return back()->with('status', __t('সব লেখা আগের অবস্থায় ফিরিয়ে আনা হয়েছে।'));
    }
}
