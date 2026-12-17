<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CareerJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'department',
        'job_type',
        'workplace_type',
        'location',
        'experience',
        'salary_range',
        'description',
        'responsibilities',
        'requirements',
        'is_active',
        'deadline',
        'sort_order',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements' => 'array',
        'is_active' => 'boolean',
        'deadline' => 'date',
        'sort_order' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            if (empty($job->slug)) {
                $job->slug = Str::slug($job->title) . '-' . Str::random(5);
            }
        });
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class, 'career_job_id');
    }
}
