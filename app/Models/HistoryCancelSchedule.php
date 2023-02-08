<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistoryCancelSchedule extends Model
{
    use SoftDeletes;
    protected $table = 'history_cancel_schedule'; 
    protected $fillable= [
        'doctor_id',
        'action',
        'start_date',
        'end_date',
        'user_id',
        'state_id'
    ];

    protected $hidden= [
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor');

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function state(){
        return $this->belongsTo(Parameter::class,'state_id','id');
    }

}
