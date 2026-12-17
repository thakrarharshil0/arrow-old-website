<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_path',
        'page_title',
        'visitor_id',
        'ip_address',
        'user_agent',
        'referrer',
    ];
}
