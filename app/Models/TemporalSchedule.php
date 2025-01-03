<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemporalSchedule extends Model
{
    use SoftDeletes;

    protected $fillable= [
        'doctor_id',
        'start',
        'end',
        'state',
        'client_id',
        'procedure_id',
        'consulting_room_id',
        'speciality_id',
        'schedule_id',
        'campaign_id',
        'user_delete',
        'rrhh_id',
    ];

    protected $hidden= [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','client','procedure','speciality_service','consulting_room','schedule');

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }

    public function schedule(){
        return $this->belongsTo(Schedule::class);
    }

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }    
}
