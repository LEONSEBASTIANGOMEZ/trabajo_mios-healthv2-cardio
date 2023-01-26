<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Type_request extends Model
{
    use SoftDeletes;

    protected $table = 'type_request';
    protected $fillable= [
        'name'
    ];
}
