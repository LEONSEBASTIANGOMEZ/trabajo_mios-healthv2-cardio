<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsultingRoom extends Model
{
    //
    use SoftDeletes;

    protected $fillable= [
        'name',
        'campaign_id',
        'code',
        'location_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('campaign');

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }

    public function procedures()
    {
        return $this->belongsToMany(Procedure::class, 'consultingroom_procedures',"consultingRoom_id");
    }

    public function doctor(){
        return $this->hasMany(Doctor::class);
    }

    public function doctor_schedule(){
        return $this->hasMany(DoctorSchedule::class);
    }

    public function schedule(){
        return $this->hasMany(Schedule::class);
    }

    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
