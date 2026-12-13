<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * v25 — ক্লাউড স্টোরেজ (S3 / Cloudflare R2) পরীক্ষা ও স্থানান্তর।
 *
 * অ্যাডমিন সেটিংসে key/bucket দিয়ে “সংযোগ পরীক্ষা” চাপলে এখানে আসে:
 *   ১. ছোট একটি ফাইল আপলোড করে দেখা হয়
 *   ২. পড়া যায় কি না যাচাই হয়
 *   ৩. আবার মুছে ফেলা হয়
 * ব্যর্থ হলে কী ভুল (key? bucket? endpoint?) সেটি বাংলায় বলে দেয়।
 */
class StorageCloudController extends Controller
{
    public function test(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()?->can('settings.edit') || $request->user()?->isAdmin(), 403);

        $disk = Media::disk();
        if ($disk === Media::DISK_PUBLIC) {
            return $this->reply($request, false, __t('এখনো ক্লাউড বাছা হয়নি — “ছবি কোথায় রাখবে”-এ s3 বা r2 দিন।'));
        }

        $path = 'health/check-'.now()->format('YmdHis').'.txt';

        try {
            Media::store($disk)->put($path, 'hiba storage check '.now()->toIso8601String(), Media::putOptions($disk));

            if (! Media::store($disk)->exists($path)) {
                return $this->reply($request, false, __t('ফাইল আপলোড হয়েছে কিন্তু পড়া যাচ্ছে না — bucket-এর permission দেখুন।'));
            }

            $url = Media::url($path, $disk);
            Media::store($disk)->delete($path);

            return $this->reply($request, true, __t('সংযোগ ঠিক আছে!').' '.($url ? __t('পাবলিক URL').': '.$url : ''));
        } catch (\Throwable $e) {
            return $this->reply($request, false, __t('সংযোগ ব্যর্থ: ').$e->getMessage());
        }
    }

    /** লোকাল storage/app/public-এর পুরোনো ছবি ক্লাউডে সরানো */
    public function migrate(Request $request): JsonResponse|RedirectResponse
    {
        abort_unless($request->user()?->can('settings.edit') || $request->user()?->isAdmin(), 403);

        if (! Media::onCloud()) {
            return $this->reply($request, false, __t('আগে ক্লাউড ডিস্ক বেছে নিন (S3 / R2)।'));
        }

        $root = storage_path('app/public');
        $moved = 0;
        $failed = 0;

        if (is_dir($root)) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (! $file->isFile()) {
                    continue;
                }
                $rel = str_replace($root.DIRECTORY_SEPARATOR, '', $file->getPathname());
                if (Media::moveFromPublic(str_replace(DIRECTORY_SEPARATOR, '/', $rel))) {
                    $moved++;
                } else {
                    $failed++;
                }
            }
        }

        return $this->reply($request, true, __t('স্থানান্তর শেষ — কপি হয়েছে ').$moved.__t('টি, ব্যর্থ ').$failed.__t('টি।'));
    }

    private function reply(Request $request, bool $ok, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => $ok, 'message' => $message], $ok ? 200 : 422);
        }

        return back()->with($ok ? 'status' : 'error', $message);
    }
}
