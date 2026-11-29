<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    protected $guarded = [];

    protected $casts = ['is_open' => 'boolean'];

    public function votes() { return $this->hasMany(PollVote::class); }

    public function optionList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $this->options))));
    }
}
