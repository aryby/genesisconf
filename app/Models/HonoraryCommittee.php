<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonoraryCommittee extends Model
{
    protected $fillable = [
        'name',
        'position',
        'notes',
    ];
}
