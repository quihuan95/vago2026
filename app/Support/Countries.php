<?php

namespace App\Support;

class Countries
{
    public static function isVietnam(?string $code): bool
    {
        return strtoupper((string) $code) === 'VN';
    }

    public static function label(?string $code): string
    {
        if ($code === null || $code === '') {
            return '';
        }

        foreach (config('countries', []) as $country) {
            if (strcasecmp((string) ($country['code'] ?? ''), $code) === 0) {
                return (string) ($country['name'] ?? $code);
            }
        }

        return $code;
    }

    /**
     * @return array<string, string> code => name, Vietnam first
     */
    public static function forSelect(): array
    {
        $items = collect(config('countries', []))
            ->mapWithKeys(fn (array $c) => [($c['code'] ?? '') => ($c['name'] ?? '')])
            ->filter(fn ($name, $code) => $code !== '' && $name !== '');

        $vietnam = $items->pull('VN');

        $sorted = $items->sort()->all();

        if ($vietnam !== null) {
            return ['VN' => $vietnam] + $sorted;
        }

        return $sorted;
    }
}
