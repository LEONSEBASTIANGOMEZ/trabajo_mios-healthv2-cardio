<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Procedure extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'name',
        'time_minutes',
        'data'
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];

}
