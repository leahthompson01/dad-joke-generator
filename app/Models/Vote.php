<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $fillable = [
        'joke_id',
        'session_id',
    ];

    public function joke(): BelongsTo
    {
        return $this->belongsTo(Joke::class);
    }
}
