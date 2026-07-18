<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ConferenceSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['key' => 'secretariat_email', 'value' => config('conference.mail.secretariat_fallback'), 'group' => 'mail'],
            ['key' => 'abstract_deadline', 'value' => config('conference.deadlines.abstract'), 'group' => 'deadlines'],
            ['key' => 'acceptance_deadline', 'value' => config('conference.deadlines.acceptance'), 'group' => 'deadlines'],
            ['key' => 'early_bird_deadline', 'value' => config('conference.deadlines.early_bird'), 'group' => 'deadlines'],
            ['key' => 'registration_open', 'value' => '1', 'group' => 'registration'],
            ['key' => 'abstract_open', 'value' => '1', 'group' => 'submission'],
        ];

        foreach ($defaults as $row) {
            Setting::query()->updateOrCreate(
                ['key' => $row['key']],
                ['value' => $row['value'], 'group' => $row['group']]
            );
        }
    }
}
