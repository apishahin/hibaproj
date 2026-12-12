<?php

namespace App\Services\Media;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * v18 — ছবি সংরক্ষণের আগে কোয়ালিটি ঠিক রেখে সাইজ কমানো (স্টোরেজ বাঁচাতে)।
 *
 * নীতি:
 *  · বড় পাশ সর্বোচ্চ 1600px (কার্ডে ৪:৩, ডিটেইলে বড় — এতেই যথেষ্ট)
 *  · JPEG/WebP → মুড অনুযায়ী 78–86 কোয়ালিটি (চোখে পার্থক্য নেই, ফাইল অনেক ছোট)
 *  · PNG → যদি স্বচ্ছতা না থাকে, JPEG-তে রূপান্তর; স্বচ্ছ থাকলে WebP
 *  · EXIF অনুযায়ী ছবি সোজা করা হয় (মোবাইলে আড়াআড়ি আসে না)
 *  · প্রগ্রেসিভ JPEG + thumb তৈরি (কার্ডে হালকা লোড)
 * সব সীমা অ্যাডমিন সেটিংস থেকে: media.max_side, media.quality, media.thumb_side
 */
class ImageOptimizer
{
    /** আপলোড নিয়ে সেভ করা — রিটার্ন করে [path, thumbPath] */
    public function store(UploadedFile $file, string $dir = 'listings', array $options = []): array
    {
        $maxSide = max(120, (int) ($options['max_side'] ?? setting('media.max_side', 1600)));
        $quality = min(95, max(50, (int) ($options['quality'] ?? setting('media.quality', 82))));
        $thumbSide = min($maxSide, max(64, (int) ($options['thumb_side'] ?? setting('media.thumb_side', 640))));

        $info = @getimagesize($file->getRealPath()) ?: null;
        if (! $info) {
            // ছবি না হলে সরাসরি রাখি (নিরাপত্তার জন্য ডিফল্ট path)
            return [\App\Support\Media::put($dir, uniqid('gift_', true).'.'.$file->getClientOriginalExtension(), fopen($file->getRealPath(), 'r')), null];
        }

        [$width, $height] = $info;
        $mime = $info['mime'] ?? 'image/jpeg';

        $image = $this->open($file->getRealPath(), $mime);
        if (! $image) {
            return [\App\Support\Media::put($dir, uniqid('gift_', true).'.'.$file->getClientOriginalExtension(), fopen($file->getRealPath(), 'r')), null];
        }

        $image = $this->orient($image, $file->getRealPath(), $mime);
        $image = $this->resize($image, $maxSide);

        [$ext, $mimeOut] = $this->pickFormat($image, $mime);
        $binary = $this->encode($image, $mimeOut, $quality);
        imagedestroy($image);

        $name = $dir . '/' . uniqid('gift_', true) . '.' . $ext;
        \App\Support\Media::store()->put($name, $binary, \App\Support\Media::putOptions());

        // থাম্বনেইল (কার্ড/লিস্টে)
        $thumb = $this->thumb($binary, $mimeOut, $thumbSide, $quality);
        $thumbName = null;
        if ($thumb) {
            $thumbName = preg_replace('/\.(\w+)$/', '_thumb.$1', $name);
            \App\Support\Media::store()->put($thumbName, $thumb, \App\Support\Media::putOptions());
        }

        return [$name, $thumbName];
    }

    private function open(string $path, string $mime): ?GdImage
    {
        $img = match ($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            'image/gif' => @imagecreatefromgif($path),
            default => null,
        };

        return $img instanceof GdImage ? $img : null;
    }

    /** EXIF Orientation অনুযায়ী ঘুরিয়ে সোজা করা */
    private function orient(GdImage $img, string $path, string $mime): GdImage
    {
        if (! in_array($mime, ['image/jpeg', 'image/jpg'], true) || ! function_exists('exif_read_data')) {
            return $img;
        }

        $exif = @exif_read_data($path);
        $deg = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($deg !== 0) {
            $rotated = imagerotate($img, $deg, 0);
            if ($rotated instanceof GdImage) {
                imagedestroy($img);

                return $rotated;
            }
        }

        return $img;
    }

    private function resize(GdImage $img, int $maxSide): GdImage
    {
        $w = imagesx($img);
        $h = imagesy($img);
        $longest = max($w, $h);

        if ($longest <= $maxSide) {
            return $img;
        }

        $scale = $maxSide / $longest;
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $canvas = imagecreatetruecolor($nw, $nh);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($img);

        return $canvas;
    }

    /** কোন ফরম্যাটে রাখব — স্বচ্ছতা থাকলে WebP, নাহলে JPEG */
    private function pickFormat(GdImage $img, string $mime): array
    {
        $hasAlpha = $mime === 'image/png' && $this->hasTransparency($img);

        if ($hasAlpha && function_exists('imagewebp')) {
            return ['webp', 'image/webp'];
        }

        return ['jpg', 'image/jpeg'];
    }

    private function hasTransparency(GdImage $img): bool
    {
        $w = imagesx($img);
        $h = imagesy($img);
        // কোণার কয়েকটি পিক্সেল দেখেই যথেষ্ট (পুরো ছবি স্ক্যান করা ভারী)
        foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as [$x, $y]) {
            $rgba = imagecolorat($img, $x, $y);
            if (($rgba & 0x7F000000) >> 24) {
                return true;
            }
        }

        return false;
    }

    private function encode(GdImage $img, string $mime, int $quality): string
    {
        ob_start();
        if ($mime === 'image/webp') {
            imagewebp($img, null, max(60, $quality));
        } else {
            // সাদা ব্যাকগ্রাউন্ড (স্বচ্ছ PNG → JPEG হলে কালো না হয়)
            $flat = imagecreatetruecolor(imagesx($img), imagesy($img));
            imagefill($flat, 0, 0, imagecolorallocate($flat, 255, 255, 255));
            imagecopy($flat, $img, 0, 0, 0, 0, imagesx($img), imagesy($img));
            imageinterlace($flat, true); // প্রগ্রেসিভ
            imagejpeg($flat, null, $quality);
            imagedestroy($flat);
        }

        return (string) ob_get_clean();
    }

    private function thumb(string $binary, string $mime, int $side, int $quality): ?string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'hiba');
        file_put_contents($tmp, $binary);
        $img = $this->open($tmp, $mime);
        @unlink($tmp);

        if (! $img) {
            return null;
        }

        $img = $this->resize($img, $side);
        $out = $this->encode($img, $mime, min(92, $quality + 4));
        imagedestroy($img);

        return $out;
    }

    /** প্রয়োজনে অ্যাডমিনের হাতে-কলমে "পুরোনো ছবি ছোট করো" টুলের জন্য */
    public function optimizeExisting(string $relativePath): int
    {
        $path = storage_path('app/public/' . $relativePath);
        if (! is_file($path)) {
            return 0;
        }

        $before = filesize($path);
        $mime = @getimagesize($path)['mime'] ?? null;
        $img = $mime ? $this->open($path, $mime) : null;
        if (! $img) {
            return 0;
        }

        $img = $this->orient($img, $path, (string) $mime);
        $img = $this->resize($img, max(400, (int) setting('media.max_side', 1600)));
        [$ext, $mimeOut] = $this->pickFormat($img, (string) $mime);
        $binary = $this->encode($img, $mimeOut, min(95, max(50, (int) setting('media.quality', 82))));
        imagedestroy($img);

        file_put_contents($path, $binary);

        return max(0, $before - filesize($path));
    }
}
