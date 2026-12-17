<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageAnalyticsSummary extends Model
{
    // Uses page_visits table with page_path as primary key string
    protected $table = 'page_visits';
    protected $primaryKey = 'page_path';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}
