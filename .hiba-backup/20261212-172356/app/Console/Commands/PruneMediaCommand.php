<?php

namespace App\Console\Commands;

use App\Models\CmsPage;
use App\Models\Listing;
use App\Models\User;
use App\Models\Wish;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * v20 — এতিম ছবি ও পুরোনো ব্যাকআপ পরিষ্কার।
 *
 * `php artisan hiba:prune-media` — শুকনো চালানোর জন্য `--dry-run`।
 * ডিফল্টে ২৪ ঘণ্টার বেশি পুরোনো, ডাটাবেসে কোথাও উল্লেখ নেই এমন ফাইল মুছে ফেলে
 * (নতুন আপলোড যাতে ভুলে মুছে না যায়, তাই ২৪ ঘণ্টার ছাড়)।
 * অ্যাডমিন সেটিংসে `media.prune_enabled` চালু থাকলে প্রতিদিন নিজে নিজেই চলে।
 */
class PruneMediaCommand extends Command
{
    protected $signature = 'hiba:prune-media {--dry-run : কিছুই মুছবে না, শুধু দেখাবে} {--hours=24 : কত ঘণ্টার বেশি পুরোনো ফাইল ধরবে} {--backups=0 : কতটির বেশি পুরোনো ব্যাকআপ মুছবে (০ = হাত দেবে না)}';

    protected $description = 'এতিম ছবি (ডাটাবেসে অব্যবহৃত) ও পুরোনো ব্যাকআপ পরিষ্কার করে';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $hours = max(1, (int) $this->option('hours'));
        $keepBackups = (int) $this->option('backups');

        $disk = Storage::disk('public');
        $used = $this->usedPaths();

        $deleted = 0;
        $freed = 0;
        $kept = 0;

        foreach (['listings', 'wishes', 'cms', 'settings', 'branding', 'avatars'] as $dir) {
            if (! $disk->exists($dir)) {
                continue;
            }

            foreach ($disk->files($dir) as $path) {
                if (in_array($path, $used, true)) {
                    continue;
                }

                // নতুন আপলোড (এখনো ফর্মে সেভ হয়নি) যেন না মোছে
                if ($disk->lastModified($path) > now()->subHours($hours)->timestamp) {
                    $kept++;

                    continue;
                }

                $size = $disk->size($path);
                if ($dry) {
                    $this->line(__t('  [হবে] ').$path.' ('.round($size / 1024).' KB)');
                } else {
                    $disk->delete($path);
                }
                $deleted++;
                $freed += $size;
            }

            // খালি ফোল্ডার থাকলে রেখে দিই (পরে আপলোড সহজ হয়)
        }

        $this->newLine();
        $this->info(($dry ? __t('শুকনো চালানো — ') : '').__t('এতিম ছবি: ').$deleted.__t('টি, জায়গা: ').
            round($freed / 1024 / 1024, 2).__t(' MB, নতুন বলে রাখা: ').$kept.__t('টি'));

        if ($keepBackups > 0) {
            $dir = storage_path('app/backups');
            if (is_dir($dir)) {
                $files = collect(File::files($dir))
                    ->filter(fn ($f) => str_ends_with($f->getFilename(), '.zip'))
                    ->sortByDesc(fn ($f) => $f->getMTime());

                $old = $files->slice($keepBackups);
                if ($dry) {
                    $this->line(__t('  [হবে] পুরোনো ব্যাকআপ মুছবে: ').$old->count().__t('টি'));
                } else {
                    $old->each(fn ($f) => File::delete($f->getPathname()));
                    $this->info(__t('পুরোনো ব্যাকআপ মোছা হয়েছে: ').$old->count().__t('টি'));
                }
            }
        }

        return self::SUCCESS;
    }

    /** ডাটাবেসে সত্যিই ব্যবহৃত সব ছবির পথ (thumb সহ) */
    private function usedPaths(): array
    {
        $paths = [];

        $add = function ($value) use (&$paths) {
            if (is_string($value) && $value !== '') {
                $paths[] = ltrim($value, '/');
            }
        };

        Listing::query()->select(['photos', 'thumb_path'])->chunk(500, function ($rows) use ($add) {
            foreach ($rows as $row) {
                foreach ((array) ($row->photos ?? []) as $p) {
                    $add($p);
                }
                $add($row->thumb_path);
                // পুরোনো থাম্বনেইল নামকরণ (_thumb যুক্ত) — মূল ছবি থাকলে সেটিও রাখি
                if ($row->thumb_path) {
                    $add(str_replace('_thumb.', '.', $row->thumb_path));
                }
            }
        });

        if (class_exists(Wish::class)) {
            Wish::query()->select(['photos', 'thumb_path'])->chunk(500, function ($rows) use ($add) {
                foreach ($rows as $row) {
                    foreach ((array) ($row->photos ?? []) as $p) {
                        $add($p);
                    }
                    $add($row->thumb_path);
                }
            });
        }

        CmsPage::query()->select(['thumbnail_path', 'hero_path'])->chunk(500, function ($rows) use ($add) {
            foreach ($rows as $row) {
                $add($row->thumbnail_path);
                $add($row->hero_path);
            }
        });

        User::query()->whereNotNull('avatar_path')->select(['avatar_path'])->chunk(500, function ($rows) use ($add) {
            foreach ($rows as $row) {
                $add($row->avatar_path);
            }
        });

        // সেটিংসে রাখা ছবি (লোগো, হোম ব্যাকগ্রাউন্ড, হিরো, কভার…)
        foreach (\App\Models\PlatformSetting::query()->whereIn('key', [
            'theme.logo_path', 'home.bg_image', 'home.hero_image', 'home.cover_image', 'seo.og_image',
        ])->pluck('value') as $value) {
            $add($value);
        }

        return array_values(array_unique($paths));
    }
}
