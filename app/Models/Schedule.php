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
        'deleted_at'
    ];

    protected $with = array('campaign','doctor_sender','doctor','client','procedure','speciality_service','consulting_room','state_object');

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


    public function doctor_sender(){
        return $this->belongsTo(Doctor::class, 'sender');
    }

    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }


    public function state_object(){
        return $this->belongsTo(Parameter::class, 'state');
    }

    //SCOPE's
    public function scopeCampaignid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('campaign_id',$id );
		}
		return $query;
	}
	public function scopeDoctorid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('doctor_id',$id);
		}
		return $query;
	}
	public function scopeProcedureid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('procedure_id',$id);
		}
		return $query;
	}
    public function scopeSpecialityid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('speciality_id',$id);
		}
		return $query;
	}
    public function scopeConsultingid($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('consulting_room_id',$id);
		}
		return $query;
	}
    public function scopeDaterange($query,$date_start,$date_end){
		if(!empty($id) && !is_null($id)){
			return $query->where([['start','>=',$date_start],['end','<=',$date]]);
		}
		return $query;
	}
}
