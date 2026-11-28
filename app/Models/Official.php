<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean', 'last_active_at' => 'datetime'];
}
