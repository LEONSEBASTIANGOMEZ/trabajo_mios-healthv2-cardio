<?php

namespace App\Models;

use Exception;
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
        'data',
        'type_programming_id',
        'type_of_appointment'
    ];

    protected $casts = [
        'data' =>'array'
    ];

    protected $appends = [
        'consulting_room_code'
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
        return $this->belongsTo(DoctorProcedure::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class,'procedure_id');
    }

    /**
     * Tipos de convenio
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function agreementTypes()
    {
        return $this->belongsToMany(Resource::class, "agreement_type_doctor_schedule", "doctor_schedule_id", "agreement_type", "id", "id");
    }

    /**
     * Tipo de modalidad
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function typeModes()
    {
        return $this->belongsToMany(Resource::class, "type_mode_doctor_schedule", "doctor_schedule_id", "type_mode", "id", "id");
    }

    public function acceptedProcedures()
    {
        return $this->belongsToMany(DoctorProcedure::class, 'accepted_procedures', 'doctor_schedule_id', 'doctor_procedure_id', 'id', 'id');
    }

    /**
     * Tipo de programación (Duración)
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function typeProgramming()
    {
        return $this->belongsTo(TypeProgramming::class);
    }

    public function getConsultingRoomCodeAttribute(){
        return $this->consulting_room->code ?? null;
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
        if(!empty($date_start) && !is_null($date_start) && !empty($date_end) && !is_null($date_end)){
            return $query->where([['date','>=',$date_start],['date','<=',$date_end]]);
        }
        return $query;
    }

    protected static function get_search_schedule_by_doctor($request)
    {
        try {

            $doctorProcedures = DoctorProcedure::where("doctor_id", $request->doctor_id);
            if (isset($request->speciality_id) && $request->speciality_id != '') {
                $doctorProcedures = $doctorProcedures->where("speciality_id", $request->speciality_id);
            }
            if (isset($request->procedure_id) && $request->procedure_id != '') {
                $doctorProcedures = $doctorProcedures->where("procedure_id", $request->procedure_id);
            }
            $doctorProcedures = $doctorProcedures->pluck("id")->toArray();

            //Se realizan dos consultas dado que al realizar el get() sin un limite los tiempos son demasiado altos
            $response = DoctorSchedule::with("acceptedProcedures")->doctorid($request->doctor_id)
            // *****************************************************************
            // ? Filtro de consulta por ids de procedimientos de doctor
            ->where(function ($query) use ($doctorProcedures) {
                $query->whereIn("speciality_id", $doctorProcedures)
                ->orWhereNull("speciality_id");
            })
            // *****************************************************************
            ->daterange($request->date_start,$request->date_end)
            ->orderBy('date','DESC')->limit(200)->get()
            ->filter(function ($schedule) use ($doctorProcedures) {
                if (!is_null($schedule->speciality_id)) return true;
                $acceptedProcedures = $schedule->acceptedProcedures()
                ->pluck('doctor_procedures.id')->toArray();
                $validation = array_intersect($doctorProcedures, $acceptedProcedures);
                if (count($acceptedProcedures) && count($validation)) {
                    return true;
                }
                return false;
            }); //se limita la consulta con el fin de mejorar tiempos

            $total_items =  DoctorSchedule::with("acceptedProcedures")->doctorid($request->doctor_id)
            // *****************************************************************
            // ? Filtro de consulta por ids de procedimientos de doctor
            ->where(function ($query) use ($doctorProcedures) {
                $query->whereIn("speciality_id", $doctorProcedures)
                ->orWhereNull("speciality_id");
            })
            // *****************************************************************
            ->daterange($request->date_start,$request->date_end)->get()
            ->filter(function ($schedule) use ($doctorProcedures) {
                if (!is_null($schedule->speciality_id)) return true;
                $acceptedProcedures = $schedule->acceptedProcedures()
                ->pluck('doctor_procedures.id')->toArray();
                $validation = array_intersect($doctorProcedures, $acceptedProcedures);
                if (count($acceptedProcedures) && count($validation)) {
                    return true;
                }
                return false;
            })
            ->count(); //conteo total de registros de acuerdo a la busqueda

            $resp = $response->map(function($info){
                return [
                    'id' => $info->id,
                    'doctor_id' => $info->doctor_id,
                    'date_start' => $info->date,
                    'hour_start' => $info->data['start'],
                    'hour_end' => $info->data['end'],
                    // 'medical_center' => $info->speciality_service['campaign']['name'] ?? '',
                    'living_room'=> $info->consulting_room['name'] ?? '',
                    'speciality' => $info->speciality_service['speciality_service']["name"] ?? 'Cualquiera',
                    'procedure' => $info->speciality_service->procedure->name ?? 'Cualquiera',
                    'type_modes' => $info->typeModes()->pluck("name")->join(", "),
                    'agreement_types' => $info->agreementTypes()->pluck("name")->join(", "),
                    'type_programming' => $info->typeProgramming->name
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
