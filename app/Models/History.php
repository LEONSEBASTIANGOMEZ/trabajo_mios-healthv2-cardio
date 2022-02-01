<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    //
    use SoftDeletes;

    protected $fillable= [
        'client_id',
        'procedure_id',
        'doctor_id',
        'action',
        'observations',
        'data',
        'tipification_id',
        'schedule_id'
    ];

    protected $hidden= [
        //'created_at',
        'updated_at',
        'deleted_at'
    ];

    //protected $with = array('doctor','client','procedure','tipification','schedule');
    protected $with = array('doctor','client','procedure','tipification');


    protected $casts = [
        'data' =>'array'
    ];

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class);
    }  
    
    public function tipification(){
        return $this->belongsTo(Tipification::class);
    }

    /*public function schedule(){
        return $this->belongsTo(Schedule::class);
    }*/


}

