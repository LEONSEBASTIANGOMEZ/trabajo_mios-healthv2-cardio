<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorProcedure extends Model
{
    //

    use SoftDeletes;
    
    protected $fillable=[
        'doctor_id',
        'speciality_id',
        'procedure_id'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','speciality_service','procedure');

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class, 'procedure_id');
    }

}
