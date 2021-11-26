<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorProcedureQuota extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'doctor_id',
        'procedure_id',
        'quotas'    
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class);
    }
}
