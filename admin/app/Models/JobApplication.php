<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'career_job_id',
        'job_title_applied',
        'full_name',
        'email',
        'phone',
        'total_experience',
        'current_company',
        'portfolio_url',
        'linkedin_url',
        'resume_path',
        'cover_note',
        'status',
        'admin_notes',
    ];

    public function careerJob(): BelongsTo
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }
}
