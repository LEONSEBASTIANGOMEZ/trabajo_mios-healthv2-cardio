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
        'data'
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];

    public function speciality(){
        return $this->belongsTo(Speciality::class);
    }

    public function doctor_procedure_quota(){
        return $this->hasMany(DoctorProcedureQuota::class);
    }

}
