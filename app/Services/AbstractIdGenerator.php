<?php

namespace App\Services;

use App\Models\AbstractSubmission;
use App\Support\SpecialtyTracks;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;

class AbstractIdGenerator
{
    public function generate(string $specialty): string
    {
        $specialty = strtoupper($specialty);

        if (! SpecialtyTracks::isValid($specialty)) {
            throw new InvalidArgumentException("Invalid specialty track: {$specialty}");
        }

        $prefix = config('conference.prefix', 'VAGO26');

        return DB::transaction(function () use ($prefix, $specialty) {
            $latest = AbstractSubmission::query()
                ->where('abstract_id', 'like', "{$prefix}-{$specialty}-%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('abstract_id');

            $next = 1;
            if (is_string($latest) && preg_match('/-'.$specialty.'-(\d+)$/', $latest, $m)) {
                $next = (int) $m[1] + 1;
            }

            return sprintf('%s-%s-%03d', $prefix, $specialty, $next);
        });
    }
}
