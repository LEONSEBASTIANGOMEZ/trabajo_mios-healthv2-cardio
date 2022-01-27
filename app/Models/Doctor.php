<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'speciality_id',
        'consulting_room_id',
        'data'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts =[
        'data' => 'array'
    ];

    protected $with = array('doctor_user','speciality_service','consulting_room');

    public function doctor_user(){
        return $this->belongsTo(DoctorUser::class, 'speciality_id');
    }


    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }

    public function doctor_procedure_quota(){
        return $this->hasMany(DoctorProcedureQuota::class);
    }

    public function schedule(){
        return $this->hasMany(Schedule::class);
    }

    public function history(){
        return $this->hasMany(History::class);
    }
    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }


}
