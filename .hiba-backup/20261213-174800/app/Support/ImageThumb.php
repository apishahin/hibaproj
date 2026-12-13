<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * আপলোড করা ছবির থাম্বনেইল — GD থাকলে রিসাইজ করে, না থাকলে মূল ছবিই ফেরত দেয়।
 * XAMPP-এ GD সাধারণত চালু থাকে; না থাকলেও সাইট ভাঙে না।
 */
class ImageThumb
{
    /** মূল ফাইল থেকে থাম্বনেইল বানিয়ে তার path ফেরত দেয় */
    public static function make(string $path, int $width = 640, string $disk = 'public'): string
    {
        try {
            if (! function_exists('imagecreatefromstring')) {
                return $path;
            }

            $storage = Storage::disk($disk);
            if (! $storage->exists($path)) {
                return $path;
            }

            $binary = $storage->get($path);
            $source = @imagecreatefromstring($binary);
            if (! $source) {
                return $path;
            }

            $w = imagesx($source);
            $h = imagesy($source);
            $targetW = min($width, $w);
            $targetH = (int) max(1, round($h * ($targetW / $w)));

            $canvas = imagecreatetruecolor($targetW, $targetH);
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetW, $targetH, $w, $h);

            $thumbPath = preg_replace('/\.(jpe?g|png|webp)$/i', '', $path).'-'.$targetW.'.jpg';
            $tmp = tempnam(sys_get_temp_dir(), 'hiba-thumb');
            imagejpeg($canvas, $tmp, 82);
            $storage->put($thumbPath, file_get_contents($tmp));

            @unlink($tmp);
            imagedestroy($canvas);
            imagedestroy($source);

            return $thumbPath;
        } catch (\Throwable $e) {
            Log::warning('[thumb] '.$e->getMessage());

            return $path;
        }
    }
}
