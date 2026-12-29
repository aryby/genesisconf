<?php

namespace App\Models;

use Database\Factories\HomeScreenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['hero_title', 'slug', 'highlights', 'welcome_text', 'date_place', 'subtitle'])]
class HomeScreen extends Model
{
    /** @use HasFactory<HomeScreenFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'highlights' => 'array',
        ];
    }
}
