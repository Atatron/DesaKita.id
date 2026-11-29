<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $guarded = [];

    protected $table = 'news';
    protected $casts = ['is_published' => 'boolean', 'published_at' => 'datetime'];
}
