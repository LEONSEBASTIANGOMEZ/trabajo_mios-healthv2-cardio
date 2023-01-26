<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class passwordReset extends Model
{

    protected $table = "password_reset";

    protected $fillable = [
        'token',
        'expire',
        'user_id',
        'active'
    ];
}
