<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParticipationOption extends Model
{
    protected $fillable = [
        'generaltitle',
        'option',
        'language',
        'submitype',
        'publication',
        'fee',
        'notes',
    ];
}
