<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'observation',
        'schelude_reposition',
        'request_response',
        'assigned_doctor',
        'campaign_id'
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
    public function assignedDoctor(){
        return $this->belongsTo(Doctor::class,'assigned_doctor','id');
    }

    public function scopeUserId($query,$id){
        if(!empty($id) && !is_null($id)){
            return $query->where('user_id',$id);
        }
        return $query;
    }


    protected static function get_request_by_user($user_id)
    {
        try {
            $response =  Request::userId($user_id)
            ->with('doctor','type_request','parameter','user','assignedDoctor')
            ->orderBy('id','DESC')->get();
            return  $response;
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }
    }


}
