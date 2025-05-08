<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PendingSchedules extends Model
{
    protected $table = 'pending_schedules';
    protected $fillable = [
        'doctor_id',
        'consulting_room_id',
        'date',
        'hour_start',
        'state',
        'extra',
    ];
        
}
