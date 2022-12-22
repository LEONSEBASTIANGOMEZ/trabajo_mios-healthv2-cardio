<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type_request extends Model
{
    use SoftDeletes;

    protected $fillable= [
        'name'
    ];
}
