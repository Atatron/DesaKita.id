<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * URL untuk berkas unggahan CMS. Mendukung foto bawaan (img/...), URL penuh,
     * disk lokal (public) dan disk S3-compatible (MEDIA_DISK=s3) untuk Vercel.
     */
    function media_url(?string $path): ?string
    {
        if (! $path) return null;
        if (preg_match('#^https?://#', $path)) return $path;
        if (str_starts_with($path, 'img/')) return asset($path);
        $disk = config('filesystems.media_disk', 'public');
        return $disk === 'public' ? asset('storage/'.$path) : Storage::disk($disk)->url($path);
    }
}
