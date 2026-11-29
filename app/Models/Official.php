<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    protected $guarded = [];
    protected $casts = ['is_active' => 'boolean', 'last_active_at' => 'datetime'];

    /** Foto bawaan (public/img/...) atau hasil unggahan CMS (storage). */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) return null;
        return str_starts_with($this->photo, 'img/') ? asset($this->photo) : asset('storage/'.$this->photo);
    }
}
