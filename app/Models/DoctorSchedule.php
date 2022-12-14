<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorSchedule extends Model
{
    //
    use SoftDeletes;

    protected $fillable=[
        'doctor_id',
        'speciality_id',
        'consulting_room_id',
        'date',
        'data'
    ];

    protected $casts = [
        'data' =>'array'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','speciality_service','consulting_room');



    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class,'procedure_id');
    }

    //SCOPE's
    public function scopeDoctorid($query,$id){
        if(!empty($id) && !is_null($id)){
            return $query->where('doctor_id',$id);
        }
        return $query;
    }
    public function scopeSpecialityid($query,$id){
        if(!empty($id) && !is_null($id)){
            return $query->whereIn('speciality_id',(array)$id);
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
            return $query->where([['date','>=',$date_start],['date','<=',$date]]);
        }
        return $query;
    }

    protected static function get_search_schedule_by_doctor($request)
    {
        try {

            $medical_center_id = $request->medical_center_id ?? null;
            if (isset($request->medical_center_id) && $request->medical_center_id != '') {
                $speciality_id = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->pluck('id')->toArray();
            }
            $speciality_id = isset($speciality_id) ?? '';

            //Se realizan dos consultas dado que al realizar el get() sin un limite los tiempos son demasiado altos
            $response = DoctorSchedule::doctorid($request->doctor_id)
            ->specialityid($speciality_id)
            ->daterange($request->date_start,$request->date_end)
            ->orderBy('id','DESC')->limit(200)->get(); //se limita la consulta con el fin de mejorar tiempos


            $total_items =  DoctorSchedule::doctorid($request->doctor_id)
            ->specialityid($speciality_id)
            ->daterange($request->date_start,$request->date_end)
            ->orderBy('id','DESC')->count(); //conteo total de registros de acuerdo a la busqueda

            $resp = $response->map(function($info){

                return [
                    'id' => $info->id,
                    'date_start' => date("Y-m-d", strtotime($info->start)),
                    'hour_start' => date("h:j:s", strtotime($info->start)),
                    'hour_end' => date("h:j:s", strtotime($info->end)),
                    'medical_center' => $info->speciality_service['campaign']['name'] ?? '',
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
