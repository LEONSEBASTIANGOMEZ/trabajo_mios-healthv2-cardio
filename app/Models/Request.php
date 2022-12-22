<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use SoftDeletes;

    protected $fillable= [
        'user_id',
        'doctor_id',
        'type_request_id',
        'parameter_id',
        'novelty_date',
        'new_date',
        'schedule',
        'site',
        'observation'
    ];

    public function doctor(){
        return $this->belongsTo(Doctor::class,'doctor_id','id');
    }
    public function type_request(){
        return $this->belongsTo(Type_request::class,'type_request_id','id');
    }
    public function parameter(){
        return $this->belongsTo(Parameter::class, 'parameter_id','id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id','id');
    }

}
