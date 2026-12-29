<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SteeringCommittee extends Model
{
    protected $fillable = [
        'name',
        'affiliation',
        'notes',
    ];
}
