<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Tipification;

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

    protected static function get_search_schedule($request,$state)
    {
        try {
         //Se realizan dos consultas dado que al realizar el get() sin un limite los tiempos son demasiado altos
         $response = Schedule::doctorid($request->doctor_id)
         ->campaignid($request->medical_center_id)
         ->procedureid($request->procedure_id)
         ->specialityid($request->speciality_id)
         ->consultingid($request->consulting_room_id)
         ->daterange($request->date_start,$request->date_end)
         ->with(['client' => function ($query) {
             if (isset($request->number_id) && $request->number_id != '') {
                 $query->where('identification', 'like', "%{$request->number_id}%");
             }
         }])
         ->whereIn('state',$state)
         ->orderBy('id','DESC')->limit(200)->get(); //se limita la consulta con el fin de mejorar tiempos

         $total_items =  Schedule::doctorid($request->doctor_id)
         ->campaignid($request->medical_center_id)
         ->procedureid($request->procedure_id)
         ->specialityid($request->speciality_id)
         ->consultingid($request->consulting_room_id)
         ->with(['client' => function ($query) {
             if (isset($request->number_id) && $request->number_id != '') {
                 $query->where('identification', 'like', "%{$request->number_id}%");
             }
         }])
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

            $reasons = Tipification::where('action', 18)->get();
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
            ->orderBy('histories.id','DESC')->limit(100)
            ->get([
                \DB::raw("json_extract(data, '$.id') AS schedule_id"),
                "tipification_id",
                'tipifications.name',
                'parameters.name as state'
            ])->unique();

            $schedule_ids = $data->pluck('schedule_id')->toArray();

            $response = Schedule::doctorid($request->doctor_id)
            ->campaignid($request->medical_center_id)
            ->procedureid($request->procedure_id)
            ->specialityid($request->speciality_id)
            ->consultingid($request->consulting_room_id)
            ->daterange($request->date_start,$request->date_end)
            ->with(['client' => function ($query) {
                if (isset($request->number_id) && $request->number_id != '') {
                    $query->where('identification', 'like', "%{$request->number_id}%");
                }
            }])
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
    protected static function get_search_schedule_by_doctor($request)
    {
        try {
         //Se realizan dos consultas dado que al realizar el get() sin un limite los tiempos son demasiado altos
         $response = Schedule::doctorid($request->doctor_id)
         ->campaignid($request->medical_center_id)
         ->procedureid($request->procedure_id)
         ->specialityid($request->speciality_id)
         ->daterange($request->date_start,$request->date_end)
         ->whereIn('state',[12,13,17,15])
         ->orderBy('id','DESC')->limit(200)->get(); //se limita la consulta con el fin de mejorar tiempos


         $total_items =  Schedule::doctorid($request->doctor_id)
         ->campaignid($request->medical_center_id)
         ->procedureid($request->procedure_id)
         ->specialityid($request->speciality_id)
         ->daterange($request->date_start,$request->date_end)
         ->whereIn('state',[12,13,17,15])
         ->orderBy('id','DESC')->count(); //conteo total de registros de acuerdo a la busqueda

         $resp = $response->map(function($info){

            return [
                'id' => $info->id,
                'date_start' => date("Y-m-d", strtotime($info->start)),
                'hour_start' => date("h:j:s", strtotime($info->start)),
                'hour_end' => date("h:j:s", strtotime($info->end)),
                'medical_center' => $info->campaign['name'] ?? '',
                'living_room'=> $info->consulting_room['name'] ?? '',
                'speciality' => $info->speciality_service['name'] ?? '',
                'procedure' => $info->procedure['name'] ?? ''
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
}
