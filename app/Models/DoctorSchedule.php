<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorSchedule extends Model
{
    //
    use SoftDeletes;

    protected $fillable=[
        'doctor_id',
        'day',
        'start',
        'end'    
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    

}
