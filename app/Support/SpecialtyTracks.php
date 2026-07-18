<?php

namespace App\Support;

class SpecialtyTracks
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return config('conference.tracks', config('abstract_tracks', []));
    }

    public static function isValid(?string $code): bool
    {
        return $code !== null && array_key_exists(strtoupper($code), self::all());
    }

    public static function label(?string $code, ?string $locale = null): string
    {
        if ($code === null || $code === '') {
            return '';
        }

        $code = strtoupper($code);
        $track = self::all()[$code] ?? null;

        if (! is_array($track)) {
            return $code;
        }

        $locale ??= app()->getLocale();
        $key = $locale === 'vi' ? 'display_vi' : 'display_en';

        return (string) ($track[$key] ?? $track['en'] ?? $code);
    }

    /**
     * @return array<string, string>
     */
    public static function forSelect(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $key = $locale === 'vi' ? 'display_vi' : 'display_en';

        $options = [];
        foreach (self::all() as $code => $track) {
            $options[$code] = (string) ($track[$key] ?? $track['en'] ?? $code);
        }

        return $options;
    }
}
