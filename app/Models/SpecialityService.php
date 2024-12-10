<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialityService extends Model
{
    use SoftDeletes;
    //
    protected $fillable= [
        'name',
        'campaign_id',
        'template_id'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    protected $with = array('campaign');

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }

    public function template(){
        return $this->belongsTo(Template::class);
    }

    public function procedure(){
        return $this->hasMany(Procedure::class,'speciality_id','id');
    }

    public function doctor(){
        return $this->hasMany(Doctor::class);
    }

    public function user(){
        return $this->hasMany(User::class);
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

    public function doctorProcedure(){
        return $this->hasMany(DoctorProcedure::class,'doctor_id','id');
    }

    public function user_speciality(){
        return $this->hasMany(UserSpeciality::class);
    }

    //SCOPE's
    public function scopeCampaignid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('campaign_id',$id );
		}
		return $query;
	}
}
