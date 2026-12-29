<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutScreen extends Model
{
    protected $fillable = [
        'title',
        'content',
        'objectives',
        'who_should_attend',
        'about_the_host_title',
        'about_the_host_content',
    ];

    protected function casts(): array
    {
        return [
            'objectives' => 'array',
        ];
    }
}
