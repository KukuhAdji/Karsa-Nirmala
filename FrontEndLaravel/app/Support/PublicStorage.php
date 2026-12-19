<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PublicStorage
{
    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback;
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (config('filesystems.disks.public.driver') === 'local') {
            return file_exists(storage_path('app/public/' . $normalized))
                ? asset('storage/' . $normalized)
                : $fallback;
        }

        return Storage::disk('public')->url($normalized);
    }
}
