<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfirmationSchedule extends Model
{
    protected $table = 'confirmation_schedule';
    
    protected $fillable = [
        'schedule_id',
        'appointment_code',
        'send_indicator',
        'indicator_confirmation',
        'reason_cancellation',
    ];

    public function schedule()
    {
        return $this->belongsTo(schedule::class);
    }
    
}
