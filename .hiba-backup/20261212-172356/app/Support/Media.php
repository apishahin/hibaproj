<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * v25 — ছবি/ফাইল কোথায় রাখা হবে তা অ্যাডমিন থেকেই ঠিক হয়:
 *   · public  → storage/app/public (আগের মতো, `php artisan storage:link` লাগে)
 *   · s3      → Amazon S3 (বা MinIO)
 *   · r2      → Cloudflare R2 (S3-সামঞ্জস্যপূর্ণ, আউটগ্রেস ফ্রি)
 *
 * অ্যাক্সেস-কি সেটিংস টেবিলে (platform_settings) থাকে, .env-এ কিছু লিখতে হয় না।
 * ফলে অ্যাডমিন প্যানেল থেকেই একবারে বদলানো যায় — সার্ভারে SSH-ও লাগে না।
 */
class Media
{
    public const DISK_PUBLIC = 'public';

    public const DISK_S3 = 's3';

    public const DISK_R2 = 'r2';

    /** অ্যাডমিন যে ডিস্ক বেছেছেন (ভুল মান হলে public-এ ফিরে আসে) */
    public static function disk(): string
    {
        $want = (string) setting('storage.disk', self::DISK_PUBLIC);

        if (in_array($want, [self::DISK_S3, self::DISK_R2], true) && self::configured($want)) {
            return $want;
        }

        return self::DISK_PUBLIC;
    }

    /** ক্লাউড ডিস্ক চালু আছে কি না (ছবি আপলোড ক্লাউডে যাবে) */
    public static function onCloud(): bool
    {
        return self::disk() !== self::DISK_PUBLIC;
    }

    /** প্রয়োজনীয় মানগুলো আছে কি না */
    public static function configured(string $disk = self::DISK_S3): bool
    {
        return filled(setting('s3.key'))
            && filled(setting('s3.bucket'))
            && ($disk === self::DISK_S3 ? filled(setting('s3.region')) : true);
    }

    /** ডিস্কের ব্যবহারযোগ্য অবজেক্ট (কনফিগারেশন রানটাইমে বসিয়ে) */
    public static function store(?string $disk = null)
    {
        return Storage::disk($disk ?: self::disk());
    }

    /** ফাইল রাখো → আপেক্ষিক path ফেরত */
    public static function put(string $dir, string $filename, $contents, ?string $disk = null, array $options = []): string
    {
        $store = self::store($disk);
        $path = trim($dir, '/').'/'.ltrim($filename, '/');

        $store->put($path, $contents, $options ?: self::putOptions($disk));

        return $path;
    }

    /** সেটিংস অনুযায়ী visibility — S3-এ private রেখে signed URL-ও দেওয়া যায় */
    public static function putOptions(?string $disk = null): array
    {
        $visibility = (string) setting('storage.visibility', 'public');

        return $visibility === 'private' ? ['visibility' => 'private'] : ['visibility' => 'public'];
    }

    /** পাবলিক URL (CDN থাকলে সেটাই) */
    public static function url(?string $path, ?string $disk = null): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        $disk = $disk ?: self::disk();

        if ($disk === self::DISK_PUBLIC) {
            return asset('storage/'.$path);
        }

        $store = self::store($disk);

        try {
            if ((string) setting('storage.visibility', 'public') === 'private') {
                return $store->temporaryUrl($path, now()->addMinutes(30));
            }

            return $store->url($path);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function exists(string $path, ?string $disk = null): bool
    {
        try {
            return self::store($disk)->exists($path);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function delete(string $path, ?string $disk = null): void
    {
        try {
            self::store($disk)->delete($path);
        } catch (\Throwable $e) {
            // নীরবে ছেড়ে দিই — ছবি না থাকলেও সাইট চলবে
        }
    }

    /** লোকাল ফাইল ক্লাউডে সরানো (মাইগ্রেশন কমান্ডের জন্য) */
    public static function moveFromPublic(string $path): bool
    {
        $local = storage_path('app/public/'.$path);
        if (! is_file($local)) {
            return false;
        }

        try {
            self::store()->put($path, fopen($local, 'r'), self::putOptions());
            @unlink($local);

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** সেটিংস থেকে S3/R2 ডিস্কের কনফিগ (config/filesystems.php-তে ব্যবহার হয়) */
    public static function diskConfig(string $disk): array
    {
        $isR2 = $disk === self::DISK_R2;

        return [
            'driver' => 's3',
            'key' => (string) setting('s3.key'),
            'secret' => (string) setting('s3.secret'),
            'region' => (string) (setting('s3.region') ?: ($isR2 ? 'auto' : 'us-east-1')),
            'bucket' => (string) setting('s3.bucket'),
            'endpoint' => setting('s3.endpoint') ?: null,
            'url' => setting('s3.url') ?: null,
            'use_path_style_endpoint' => (bool) setting_bool('s3.use_path_style', $isR2),
            'visibility' => (string) setting('storage.visibility', 'public'),
            'throw' => false,
            'options' => $isR2 ? ['CacheControl' => 'public, max-age=31536000'] : [],
        ];
    }
}
