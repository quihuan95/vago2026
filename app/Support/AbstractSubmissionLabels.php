<?php

namespace App\Support;

class AbstractSubmissionLabels
{
    public static function specialty(?string $code, ?string $locale = null): string
    {
        return SpecialtyTracks::label($code, $locale);
    }

    public static function submissionType(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.abstract.submission_type_labels.{$value}", $value, $locale);
    }

    public static function presentationType(?string $value, ?string $locale = null): string
    {
        return self::lang("forms.abstract.presentation_type_labels.{$value}", $value, $locale);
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
