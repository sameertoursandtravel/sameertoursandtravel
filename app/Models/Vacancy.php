<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacancy extends Model
{
    protected $fillable = [
        'slug', 'reference_code', 'country', 'country_code', 'title', 'category',
        'summary', 'description', 'responsibilities', 'requirements',
        'english_level', 'trc_assistance', 'is_featured', 'status',
        'sort_order', 'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'responsibilities' => 'array',
            'requirements' => 'array',
            'trc_assistance' => 'boolean',
            'is_featured' => 'boolean',
            'posted_at' => 'datetime',
        ];
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open')->orderBy('sort_order');
    }

    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Flag emoji generated from the ISO country code (no image dependency).
     */
    public function getFlagAttribute(): string
    {
        $code = strtoupper($this->country_code);

        return mb_chr(127397 + ord($code[0])).mb_chr(127397 + ord($code[1]));
    }
}
