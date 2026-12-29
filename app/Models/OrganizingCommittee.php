<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizingCommittee extends Model
{
    protected $fillable = [
        'name',
        'affiliation',
        'notes',
    ];
}
