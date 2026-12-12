<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CmsPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** অ্যাডমিন নতুন পেজ তৈরি, সম্পাদনা, প্রকাশ ও মেনুতে দেখানো নিয়ন্ত্রণ করেন */
class CmsPageController extends Controller
{
    public function index()
    {
        return view('admin.cms-pages', [
            'title' => __t('পেজ ব্যবস্থাপনা — হীবা'),
            'activeNav' => 'admin.cms',
            'pages' => CmsPage::orderBy('sort_order')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.cms-page-form', [
            'title' => __t('নতুন পেজ — হীবা'),
            'activeNav' => 'admin.cms',
            'page' => new CmsPage(['is_published' => true, 'blocks' => session('cms.new.blocks')]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->withImages($data, $request);
        if (empty($data['blocks']) && is_array($staged = session('cms.new.blocks'))) {
            $data['blocks'] = $staged;
        }
        session()->forget('cms.new.blocks');
        $page = CmsPage::create($data + ['created_by' => $request->user()->id]);

        AuditLog::record('cms.page.created', $request->user()->id, CmsPage::class, $page->id, ['slug' => $page->slug]);

        return redirect()->route('admin.cms.pages.index')->with('status', __t('পেজ তৈরি হয়েছে: /p/').$page->slug);
    }

    public function edit(CmsPage $page)
    {
        return view('admin.cms-page-form', [
            'title' => __t('পেজ সম্পাদনা — হীবা'),
            'activeNav' => 'admin.cms',
            'page' => $page,
        ]);
    }

    public function update(Request $request, CmsPage $page)
    {
        $page->update($this->withImages($this->validated($request, $page), $request, $page));
        AuditLog::record('cms.page.updated', $request->user()->id, CmsPage::class, $page->id, ['slug' => $page->slug]);

        return redirect()->route('admin.cms.pages.index')->with('status', __t('পেজ হালনাগাদ হয়েছে।'));
    }

    /** নতুন ব্লক যোগ — অ্যাডমিন বাটনে চাপলেই */
    public function addBlock(Request $request, string $page)
    {
        $type = (string) $request->input('block_type');
        abort_unless(array_key_exists($type, \App\Support\CmsBlocks::TYPES), 404);

        $blocks = [];
        if ($page !== 'new') {
            $model = CmsPage::findOrFail((int) $page);
            $blocks = $model->blocks
                ?: (filled($model->body_bn) || $model->hero_path
                    ? \App\Support\CmsBlocks::fromBody((string) $model->body_bn, $model->hero_path)
                    : []);
        }
        $blocks[] = \App\Support\CmsBlocks::blank($type);

        if ($page === 'new') {
            // নতুন পেজ: সেশনে রাখি, পরে store-এ একসাথে যাবে
            session(['cms.new.blocks' => $blocks]);

            return redirect()->route('admin.cms.pages.create')->with('status', __t('ব্লক যোগ হয়েছে।'));
        }

        $model->update(['blocks' => $blocks]);
        AuditLog::record('cms.block.added', $request->user()->id, CmsPage::class, $model->id, ['type' => $type]);

        return redirect()->route('admin.cms.pages.edit', $model)->with('status', __t('ব্লক যোগ হয়েছে।'));
    }

    public function destroy(CmsPage $page)
    {
        $slug = $page->slug;
        $page->delete();
        AuditLog::record('cms.page.deleted', auth()->id(), CmsPage::class, null, ['slug' => $slug]);
        \Illuminate\Support\Facades\Cache::forget('cms.menu');
        \Illuminate\Support\Facades\Cache::forget('cms.footer');

        return back()->with('status', __t('পেজ মুছে ফেলা হয়েছে।'));
    }

    private function validated(Request $request, ?CmsPage $page = null): array
    {
        $data = $request->validate([
            'title_bn' => ['required', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', 'alpha_dash', 'unique:cms_pages,slug'.($page ? ','.$page->id : '')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body_bn' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'menu_label' => ['nullable', 'string', 'max:80'],
            'meta_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['show_in_menu'] = $request->boolean('show_in_menu');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['layout'] = in_array($request->input('layout'), ['page', 'wide', 'landing'], true)
            ? $request->input('layout')
            : 'page';
        $data['external_url'] = $request->input('external_url') ?: null;

        // ব্লক-বিল্ডার: blocks[0][type], blocks[0][field] ... — খালি ব্লক বাদ দেওয়া হয়
        $incoming = $request->input('blocks');
        if (is_array($incoming)) {
            $blocks = [];
            foreach ($incoming as $row) {
                if (! is_array($row) || empty($row['type'])) {
                    continue;
                }
                if (! array_key_exists($row['type'], \App\Support\CmsBlocks::TYPES)) {
                    continue;
                }
                $clean = ['type' => $row['type'], 'id' => $row['id'] ?? uniqid('b', true)];
                $hasContent = false;
                foreach (\App\Support\CmsBlocks::TYPES[$row['type']]['fields'] as $field => $meta) {
                    $value = trim((string) ($row[$field] ?? ''));
                    $clean[$field] = $value;
                    $hasContent = $hasContent || $value !== '';
                }
                if ($hasContent) {
                    $blocks[] = $clean;
                }
            }
            $data['blocks'] = $blocks;

            // প্রথম rich_text ব্লক → পুরোনো body_bn (সার্চ/SEO/পুরোনো থিমের জন্য)
            foreach ($blocks as $b) {
                if ($b['type'] === 'rich_text' && ! empty($b['body'])) {
                    $data['body_bn'] = $b['body'];
                    break;
                }
            }
        }

        // পেজ-থিম: রঙ ও প্রস্থ
        $data['theme'] = [
            'accent' => preg_match('/^#[0-9a-f]{6}$/i', (string) $request->input('theme_accent')) ? $request->input('theme_accent') : null,
            'width' => in_array($request->input('theme_width'), ['narrow', 'normal', 'wide'], true) ? $request->input('theme_width') : null,
            'hero_align' => in_array($request->input('theme_hero_align'), ['left', 'center'], true) ? $request->input('theme_hero_align') : null,
            'hide_hero' => $request->boolean('theme_hide_hero'),
        ];

        if (blank($data['slug'] ?? null)) {
            $data['slug'] = Str::slug($data['title_bn']) ?: 'page-'.Str::random(5);
        }

        return $data;
    }

    /** থাম্বনেইল ও হিরো ছবি সংরক্ষণ (পুরোনো ছবি থাকলে প্রতিস্থাপন) */
    private function withImages(array $data, Request $request, ?CmsPage $page = null): array
    {
        foreach (['thumbnail' => 'thumbnail_path', 'hero' => 'hero_path'] as $input => $column) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $request->validate([
                $input => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            ]);

            if ($page?->{$column}) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($page->{$column});
            }

            // v18 — ছবি ছোট করে সেভ (কোয়ালিটি রেখে)
            [$stored] = app(\App\Services\Media\ImageOptimizer::class)->store($request->file($input), 'cms');
            $data[$column] = $stored;
            $data[$input === 'thumbnail' ? 'thumb_derived' : 'hero_derived'] = \App\Support\ImageThumb::make($stored, $input === 'thumbnail' ? 640 : 1280);
        }

        if ($request->boolean('remove_thumbnail') && $page?->thumbnail_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($page->thumbnail_path);
            $data['thumbnail_path'] = null;
        }

        if ($request->boolean('remove_hero') && $page?->hero_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($page->hero_path);
            $data['hero_path'] = null;
        }

        return $data;
    }
}
