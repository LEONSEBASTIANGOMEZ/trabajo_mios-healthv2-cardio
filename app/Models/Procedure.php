<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Procedure extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'name',
        'speciality_id',
        'duration',
        'data',
        'observation',
        'path_preparation'
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];

    protected $with = array('speciality_service');

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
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

    public function DoctorProcedure(){
        return $this->hasMany(DoctorProcedure::class);
    }

}
