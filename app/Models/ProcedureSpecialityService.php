<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcedureSpecialityService extends Model
{
    
    use SoftDeletes;

    // protected $fillable=[
    //     'procedure_id',
    //     'speciality_service_id',
    // ];

    // protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

}
