<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallForPaperScreen extends Model
{
    protected $fillable = [
        'title',
        'content',
        'welcom_contributions',
        'contributions',
        'notes_contributions',
        'is_publiched',
    ];

    protected function casts(): array
    {
        return [
            'contributions' => 'array',
        ];
    }
}
