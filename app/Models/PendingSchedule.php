<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendingSchedule extends Model
{
    protected $table = 'pending_schedules';
    protected $fillable = [ 
        'doctor_id',
        'speciality_id',
        'consulting_room_id',
        'type_programming_id',
        'date',
        'hour_start',
        'hour_end',
        'day',
        'state',
        'extra', 
    ];

    protected $casts = [
        'extra' => 'array',
    ];
}
