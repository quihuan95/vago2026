<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbstractSubmission extends Model
{
    protected $fillable = [
        'abstract_id',
        'specialty',
        'track_other',
        'title',
        'authors',
        'email',
        'phone',
        'country',
        'institution',
        'submission_type',
        'presentation_type',
        'file_path',
        'form_language',
        'email_status',
        'email_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'email_sent_at' => 'datetime',
        ];
    }
}
