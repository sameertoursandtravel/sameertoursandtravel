<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    protected $fillable = [
        'full_name', 'phone', 'email', 'country_interested', 'position_interested',
        'message', 'resume_path', 'resume_disk', 'resume_original_name',
        'vacancy_id', 'status',
    ];

    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }
}
