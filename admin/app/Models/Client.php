<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'logo',
        'icon_name',
        'website_url',
        'row_position',
        'show_on_home',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'row_position' => 'integer',
        'show_on_home' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
