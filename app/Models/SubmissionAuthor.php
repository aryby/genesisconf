<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionAuthor extends Model
{
    protected $fillable = [
        'position',
        'first_name',
        'last_name',
        'email',
        'affiliation',
        'country',
        'is_corresponding',
    ];

    protected function casts(): array
    {
        return [
            'is_corresponding' => 'boolean',
        ];
    }

    public function paperSubmission(): BelongsTo
    {
        return $this->belongsTo(PaperSubmission::class);
    }
}
