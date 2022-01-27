<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    //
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
        'campaign_id',
        'sender',
        'date_client',
        'first_date'
    ];

    protected $hidden= [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','client','procedure','speciality_service','consulting_room');

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }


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
        return $this->hasMany(Schedule::class);
    }

    public function doctorSender(){
        return $this->belongsTo(Doctor::class, 'sender');
    }

    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }        
}
