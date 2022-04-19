<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreferredDoctor extends Model
{
    protected $fillable= [
        'name',
        'state'
    ];
}
