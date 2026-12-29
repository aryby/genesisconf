<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InternationalScientificCommittee extends Model
{
    protected $fillable = [
        'name',
        'institution',
        'country',
        'notes',
    ];
}
