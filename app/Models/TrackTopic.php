<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackTopic extends Model
{
    protected $fillable = [
        'track',
        'topics',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'topics' => 'array',
        ];
    }
}
