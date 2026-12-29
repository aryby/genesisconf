<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class PaperSubmission extends Model
{
    protected $fillable = [
        'user_id',
        'paper_id',
        'participant_category',
        'submission_type',
        'language',
        'track',
        'title',
        'abstract',
        'keywords',
        'ai_usage',
        'manuscript_path',
        'source_file_path',
        'status',
        'originality_confirmed',
        'anonymized_confirmed',
        'similarity_check_confirmed',
        'presentation_confirmed',
        'privacy_confirmed',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'originality_confirmed' => 'boolean',
            'anonymized_confirmed' => 'boolean',
            'similarity_check_confirmed' => 'boolean',
            'presentation_confirmed' => 'boolean',
            'privacy_confirmed' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function authors(): HasMany
    {
        return $this->hasMany(SubmissionAuthor::class)->orderBy('position');
    }
}
