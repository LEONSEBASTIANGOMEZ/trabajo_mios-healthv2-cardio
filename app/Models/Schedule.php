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
		if(!empty($date_start) && !is_null($date_start) && !empty($date_end) && !is_null($date_end)){
			return $query->where([['start','>=',$date_start.' 00:00:00'],['end','<=',$date_end.' 23:59:59']]);
		}
		return $query;
	}
    public function scopeClientId($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->whereIn('client_id',$id);
		}
		return $query;
	}

    protected static function get_report_schedule($request)
    {
        try {
            if (isset($request->number_id) && $request->number_id != '') {
                $ids = \DB::table('clients')
                ->where('identification',$request->number_id)->pluck('id')->toArray();
            }
            $clients_ids = isset($ids) ? (array)$ids : '';
            //Se realizan dos consultas dado que al realizar el get() sin un limite los tiempos son demasiado altos
            $response = Schedule::doctorid($request->doctor_id)
            ->campaignid($request->medical_center_id)
            ->procedureid($request->procedure_id)
            ->specialityid($request->speciality_id)
            ->consultingid($request->consulting_room_id)
            ->daterange($request->date_start,$request->date_end)
            ->clientId($clients_ids)
            ->orderBy('id','DESC')->get();

            $resp = $response->map(function($info){
                return [
                    'Doctor' => $info->doctor['first_name'].' '.$info->doctor['last_name'] ?? '',
                    'Especialidad' => $info->procedure['speciality_service']['name'].' '.$info->client['data']['last_name'] ?? '',
                    'Procedimiento' => $info->procedure['name'] ?? '',
                    'Duracion' => $info->procedure['duration'] ?? '',
                    'Consultorio'=> $info->consulting_room['name'] ?? '',
                    'Paciente'=> $info->client['data']['first_name'].' '.$info->client['data']['last_name'] ?? '',
                    'Documento_del_paciente'=>  $info->client['identification'] ?? '',
                    'Edad'=> $info->client['data']['age'] ?? '',
                    'Telefono_de_contacto'=> $info->client['data']['mobile1'] ?? '',
                    'Entidad_afiliado'=>  $info->client['data']['entity']  ?? '',
                    'Fecha_cita'=> $info->start ?? '',
                    'Fecha_fin_de_cita'=> $info->end ?? '',
                    'Estado'=> $info->state_object['name'] ?? ''
                ];
                });

            return $resp->toArray();
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }
    }


}
