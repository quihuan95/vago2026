<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    protected $fillable = [
        'name',
        'title',
        'affiliation',
        'bio_en',
        'bio_vi',
        'photo_path',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function bio(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'vi' ? ($this->bio_vi ?: $this->bio_en) : ($this->bio_en ?: $this->bio_vi);
    }
}
