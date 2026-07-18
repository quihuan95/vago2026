<?php

namespace App\Support;

class StorageUrl
{
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'storage/')) {
            return '/'.$path;
        }

        return '/storage/'.$path;
    }

    public static function absoluteUrl(?string $path): ?string
    {
        $relative = self::url($path);

        if ($relative === null) {
            return null;
        }

        $base = rtrim((string) (env('PUBLIC_STORAGE_URL') ?: env('APP_URL')), '/');

        // Prefer APP_URL origin without accidental subdirectory when PUBLIC_STORAGE_URL unset
        if (! env('PUBLIC_STORAGE_URL')) {
            $parsed = parse_url((string) env('APP_URL'));
            if (is_array($parsed) && isset($parsed['scheme'], $parsed['host'])) {
                $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';
                $base = $parsed['scheme'].'://'.$parsed['host'].$port;
            }
        }

        return $base.$relative;
    }
}
