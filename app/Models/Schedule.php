<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Tipification;

class Schedule extends Model
{
    use SoftDeletes;

    protected $table = 'schedules';

    protected $fillable= [
        'doctor_id',
        'appointment_code',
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
        'first_date',
        'mode_id',
        'meeting_type_id',
        'procedure_type_id',
        'programming_type_id',
        'meeting_sub_type_id',
        'observations',
        'other_information',
        'rrhh_id',
        'fechasolicitaasignarcita',
        'fechaofrecimientocita',
        'fechasolicitudcita',
        'patientEmail',
        'patientName'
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

    public function mode()
    {
        return $this->belongsTo(Resource::class, "mode_id");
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

    public function confirmation_schedule(){
        return $this->hasOne(ConfirmationSchedule::class, 'schedule_id');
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
			return $query->where([['start','>=',$date_start],['end','<=',$date_end]]);
		}
		return $query;
	}
    public function scopeClientId($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->whereIn('client_id',$id);
		}
		return $query;
	}

    protected static function get_search_schedule($request,$state)
    {
        try {
            $dateStart= date_format(date_create($request->date_start), 'Y-m-d');
            $dateEnd= date_format(date_create($request->date_end), 'Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateEnd . '+1 day'));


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
         ->whereBetween('start', [$dateStart, $dateEnd])
         ->clientId($clients_ids)
         ->whereIn('state',$state)
         ->orderBy('start','ASC')->limit(200)->get(); //se limita la consulta con el fin de mejorar tiempos

         $total_items =  Schedule::doctorid($request->doctor_id)
         ->campaignid($request->medical_center_id)
         ->procedureid($request->procedure_id)
         ->specialityid($request->speciality_id)
         ->consultingid($request->consulting_room_id)
         ->clientId($clients_ids)
         ->whereBetween('start', [$dateStart, $dateEnd])
         ->whereIn('state',$state)->count(); //conteo total de registros de acuerdo a la busqueda

         $resp = $response->map(function($info){

            return [
                'id' => $info->id,
                'patient' => $info->client['data']['first_name'].' '.$info->client['data']['last_name'] ?? '',
                'patient_id' => $info->client['id'] ?? '',
                'id_number'=> $info->client['identification'] ?? '',
                'patient_phone'=> $info->client['data']['mobile1'] ?? '',
                'appointment_date'=> $info->start ?? '',
                'test'=> $info->procedure['name'] ?? '',
                'test_id'=> $info->procedure['id'] ?? '',
                'doctor_name'=> $info->doctor['first_name'].' '.$info->doctor['last_name'] ?? '',
                'doctor_id'=> $info->doctor['id'] ?? '',
                'living_room'=> $info->consulting_room['name'] ?? '',
                'state'=> $info->state_object['name'] ?? '',
                'campaign_id' => $info->campaign_id ?? ''
            ];
            });

         return [
             'data' =>$resp->toArray(),
             'total_items' => $total_items
         ];
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }
    }

    protected static function get_search_schedule_with_history($request,$state)
    {
        try {

            $reasons = Tipification::whereIn('action', [18,16])->get();
            $reason_ids = $reasons->pluck('id')->toArray();

			$data = \DB::table('histories')
            ->leftJoin('tipifications', 'histories.tipification_id', '=', 'tipifications.id')
            ->leftJoin('parameters', 'tipifications.action', '=', 'parameters.id')
            ->where(function($query) use($request,$reason_ids){
                if(!empty($request->reason_id) && !is_null($request->reason_id)){
                    $query->where('tipification_id', $request->reason_id);
                }
                $query->whereIn('tipification_id', $reason_ids);
            })
            ->where(function($query) use($request){
                if(isset($request->date_start) && isset($request->date_end)){
                    $query->where([[\DB::raw("json_extract(data, '$.start')"),'>=',$request->date_start],[\DB::raw("json_extract(data, '$.end')"),'<=',$request->date_end]]);
                }
            })
            ->orderBy('histories.id','DESC')->limit(100)
            ->get([
                \DB::raw("json_extract(data, '$.id') AS schedule_id"),
                "tipification_id",
                'tipifications.name',
                'parameters.name as state'
            ])->unique();

            $schedule_ids = $data->pluck('schedule_id')->toArray();

            if (isset($request->number_id) && $request->number_id != '') {
                $ids = \DB::table('clients')
                ->where('identification',$request->number_id)->pluck('id')->toArray();
            }
            $clients_ids = isset($ids) ? (array)$ids : '';


            $response = Schedule::doctorid($request->doctor_id)
            ->campaignid($request->medical_center_id)
            ->procedureid($request->procedure_id)
            ->specialityid($request->speciality_id)
            ->consultingid($request->consulting_room_id)
            ->clientId($clients_ids)
            ->whereIn('id',$schedule_ids)
            ->withTrashed()
            ->orderBy('id','DESC')->get();

            $resp = $response->map(function($info) use($data){


                $search_state = current($data->where('schedule_id',$info->id)->toArray());
                $state= isset($search_state->state ) ? $search_state->state  : 'Cancelada' ;
                $reason_name = isset($search_state->name ) ? $search_state->name  : 'Motivo no encontrado' ;

                $morphemes = substr($state , -2); //Conjugado verbo -¿por que?-|Por que si XD|
                if ($morphemes == 'ar') {
                    $combine = 'ada';
                    $state = str_replace($morphemes,$combine,$state);
                }

                return [
                    'id' => $info->id,
                    'patient' => $info->client['data']['first_name'].' '.$info->client['data']['last_name'] ?? '',
                    'patient_id' => $info->client['id'] ?? '',
                    'id_number'=> $info->client['identification'] ?? '',
                    'patient_phone'=> $info->client['data']['mobile1'] ?? '',
                    'appointment_date'=> $info->start ?? '',
                    'test'=> $info->procedure['name'] ?? '',
                    'test_id'=> $info->procedure['id'] ?? '',
                    'doctor_name'=> $info->doctor['first_name'].' '.$info->doctor['last_name'] ?? '',
                    'doctor_id'=> $info->doctor['id'] ?? '',
                    'living_room'=> $info->consulting_room['name'] ?? '',
                    'state'=> $state ,
                    'reason_name'=> $reason_name,
                    'campaign_id' => $info->campaign_id ?? ''
                ];
                });

            return [
                'data' =>$resp->toArray(),
                'total_items' => $resp->count()
            ];
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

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
