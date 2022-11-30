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
        'schedule_id',
        'user_id',
        'state_id'
    ];

    protected $hidden= [
        'updated_at',
        'deleted_at'
    ];


    protected $with = array('doctor','client','procedure','tipification');


    /* protected $casts = [
        'data' =>'array'
    ]; */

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
    public function state(){
        return $this->belongsTo(Parameter::class,'state_id','id');
    }


}

