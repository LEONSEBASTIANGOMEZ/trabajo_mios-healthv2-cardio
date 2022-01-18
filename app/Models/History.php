<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class History extends Model
{
    //
    use SoftDeletes;

    protected $fillable= [
        'client_id',
        'procedure_id',
        'doctor_id',
        'action',
        'observations',
        'data',
        'tipifications_id',
        'schedules_id'
    ];

    protected $hidden= [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'data' =>'array'
    ];

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class);
    }  
    
    public function tipifications(){
        return $this->belongsTo(Tipification::class, 'tipifications_id');
    }

    public function schedules(){
        return $this->belongsTo(schedule::class, 'schedules_id');
    }


}
