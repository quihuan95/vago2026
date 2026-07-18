<?php

namespace App\Support;

class RegistrationLabels
{
    public static function category(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.registration.categories.{$value}", $value, $locale);
    }

    public static function academicTitle(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.registration.academic_titles.{$value}", $value, $locale);
    }

    public static function professionalTitle(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.registration.professional_titles.{$value}", $value, $locale);
    }

    public static function paymentMethod(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.registration.payment_methods.{$value}", $value, $locale);
    }

    public static function paymentStatus(?string $value, ?string $locale = null): string
    {
        $key = is_string($value) ? $value : (string) $value;

        return self::lang("payment.status.{$key}", $key, $locale);
    }

    protected static function lang(string $key, ?string $fallback, ?string $locale): string
    {
        if ($fallback === null || $fallback === '') {
            return '';
        }

        $translated = __("conference.{$key}", [], $locale);

        return $translated === "conference.{$key}" ? $fallback : $translated;
    }
}
