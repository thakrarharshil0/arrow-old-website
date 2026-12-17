<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'category',
        'location',
        'image',
        'description',
        'client_name',
        'year',
        'is_featured_home',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_featured_home' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
