<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class PublicMedia
{
    public static function url(?string $path = null): string
    {
        $fallback = asset('images/gm-placeholder.svg');

        if (empty($path)) {
            return $fallback;
        }

        $path = trim(str_replace('\\', '/', $path));

        if (preg_match('~^https?://~i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');

        $path = preg_replace(
            '~^(storage/|public/)+~',
            '',
            $path
        );

        if (preg_match('~(^|/)\.\.(/|$)~', $path)) {
            return $fallback;
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        if (str_starts_with($path, 'images/') &&
            is_file(public_path($path))) {
            return asset($path);
        }

        return $fallback;
    }
}