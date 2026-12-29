<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoChairCommittee extends Model
{
    protected $fillable = [
        'name',
        'affiliation',
        'notes',
    ];
}
