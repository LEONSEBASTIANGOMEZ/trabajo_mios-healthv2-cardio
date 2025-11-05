<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PendingCancellation extends Model
{
    protected $table = 'pending_cancellations';


    protected $fillable = [
        'appointment_code',
        'state',
        'data',
        'logs_servinte',
    ];


    protected $attributes = [
        'state' => 0, // 0 = pendiente
    ];

    protected $casts = [
        'state' => 'integer',
        'data' => 'array',
        'logs_servinte' => 'array',
    ];

    public function scopePending($query)
    {
        return $query->where('state', 0);
    }

    public function scopeProcessed($query)
    {
        return $query->where('state', 1);
    }
}