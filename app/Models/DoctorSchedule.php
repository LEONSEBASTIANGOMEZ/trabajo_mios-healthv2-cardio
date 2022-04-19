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
        'speciality_id',
        'consulting_room_id',
        'date',
        'data'
    ];

    protected $casts = [
        'data' =>'array'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','speciality_service','consulting_room');



    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }



}
