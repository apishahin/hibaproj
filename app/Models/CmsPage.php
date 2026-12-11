<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CmsPage extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'blocks' => 'array',
        'theme' => 'array',
        'show_in_menu' => 'boolean',
        'show_in_footer' => 'boolean',
        'is_published' => 'boolean',
    ];

    /** ছবির পাবলিক URL (storage:link থাকলে) */
    public function thumbUrl(): ?string
    {
        $path = $this->thumb_derived ?: $this->thumbnail_path;

        return $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    }

    public function heroUrl(): ?string
    {
        $path = $this->hero_derived ?: $this->hero_path;

        return $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    }

    public function publicUrl(): string
    {
        return $this->external_url ?: route('cms.show', $this->slug);
    }

    protected static function booted(): void
    {
        static::saving(function (self $page) {
            if (blank($page->slug)) {
                $page->slug = Str::slug($page->title_bn) ?: 'page-'.Str::random(5);
            }
        });

        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('cms.menu');
            \Illuminate\Support\Facades\Cache::forget('cms.footer');
        });
        static::deleted(fn () => \Illuminate\Support\Facades\Cache::forget('cms.menu'));
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** মেনুতে দেখানোর জন্য */
    public static function menuItems()
    {
        return static::published()->where('show_in_menu', true)->orderBy('sort_order')->orderBy('title_bn')->get();
    }

    /** হেডারে ব্যবহারের শর্টকাট (ক্যাশসহ) */
    public static function inMenu()
    {
        return \Illuminate\Support\Facades\Cache::remember('cms.menu', 300, fn () => static::menuItems());
    }

    /** ফুটার লিংকের জন্য */
    public static function inFooter()
    {
        return \Illuminate\Support\Facades\Cache::remember('cms.footer', 300, fn () => static::published()
            ->where('show_in_footer', true)->orderBy('sort_order')->orderBy('title_bn')->get());
    }

    public function menuLabel(): string
    {
        return $this->menu_label ?: $this->title_bn;
    }

    /** লেখাকে অনুচ্ছেদে ভেঙে নিরাপদ HTML */
    public function bodyHtml(?string $locale = null): string
    {
        $body = $locale === 'en' ? ($this->body_en ?: $this->body_bn) : ($this->body_bn ?: $this->body_en);
        $body = trim((string) $body);

        if ($body === '') {
            return '';
        }

        return collect(preg_split("/\n\s*\n/", $body))
            ->map(fn ($para) => '<p>'.nl2br(e(trim($para))).'</p>')
            ->implode("\n");
    }

}
