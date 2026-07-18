<?php

namespace App\Support;

use Carbon\Carbon;

class ConferenceFeeCalculator
{
    /**
     * Registration fee in VND (on-site / fee1 rate).
     * Method name kept for backward compatibility with the registration wizard.
     */
    public static function amountUsd(
        ?string $country,
        string $professionalTitle,
        ?Carbon $asOf = null,
    ): float {
        unset($country, $asOf);

        $title = match ($professionalTitle) {
            'member', 'student_trainee_nurse' => 'member',
            'non_member', 'doctor' => 'non_member',
            default => 'non_member',
        };

        return (float) config("conference.fees.{$title}", config('conference.fees.non_member', 0));
    }

    public static function currency(): string
    {
        return 'VND';
    }

    public static function formatAmount(float $amount): string
    {
        if ($amount <= 0) {
            return '0';
        }

        return number_format($amount, 0, ',', '.');
    }
}
