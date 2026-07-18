<?php

namespace App\Services;

use App\Models\Registration;
use Illuminate\Support\Facades\DB;

class DelegateIdGenerator
{
    public function generate(): string
    {
        $prefix = config('conference.prefix', 'VAGO26');

        return DB::transaction(function () use ($prefix) {
            $latest = Registration::query()
                ->where('delegate_id', 'like', "{$prefix}-DEL-%")
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('delegate_id');

            $next = 1;
            if (is_string($latest) && preg_match('/-DEL-(\d+)$/', $latest, $m)) {
                $next = (int) $m[1] + 1;
            }

            return sprintf('%s-DEL-%04d', $prefix, $next);
        });
    }
}
