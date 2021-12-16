<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorProcedure extends Model
{
    //
    protected $fillable=[
        'user_id',
        'speciality_id',
        'procedure_id'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('speciality_service','procedure');

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class, 'procedure_id');
    }

}
