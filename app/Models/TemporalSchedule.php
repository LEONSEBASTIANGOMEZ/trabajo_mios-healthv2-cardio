<?php

namespace App\Models;

use App\Enums\ScheduleStates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateInterval;
use DateTime;
use Illuminate\Support\Facades\DB;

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


    /**
     * Método que calcula la fecha y hora final de la cita     *
     */
    public static function calculateEndDate($start_date, $programming_type_id){
        try {
            $start_date = new DateTime($start_date);
            // Obtenemos la duración de la cita en formato H:i
            $duration = TypeProgramming::where('id', $programming_type_id)->value('duration');

            // Convertimos la duración a un objeto DateInterval
            $duration_interval = new DateInterval('PT' . str_replace(':', 'H', $duration) . 'M');

            // Sumamos la duración a la fecha de inicio
            $start_date->add($duration_interval);

            // Obtenemos la fecha de finalización
            $end_date = $start_date->format('Y-m-d H:i:s');

            return $end_date;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /**
     * Método que retorna la disponibilidad de un doctor en cierto horario
     * en un consultorio y según la especialidad
     */
    public static function getTemporalSchedule(
        $doctor_id,
        $consulting_room_id,
        $start_date,
        $programming_type_id,
        $client_id,
        $state_cancelada,
        $specialty_id
    ){
        try {

            $end_date = self::calculateEndDate($start_date,$programming_type_id);

            $temporalScheduleRegister = TemporalSchedule::where('doctor_id',$doctor_id)
            ->where('state','!=', $state_cancelada)
            ->where('consulting_room_id',$consulting_room_id)
            ->where('speciality_id',$specialty_id)
            ->where(function ($query) use ($start_date, $end_date) {
                $query->where(function ($subQuery) use ($start_date, $end_date) {
                    $subQuery->where('start', '<', $end_date)
                             ->where('end', '>', $start_date);
                });
            })
            ->get();

            $available = $temporalScheduleRegister->filter(function ($temporalSchedule) {
                return $temporalSchedule->state == ScheduleStates::NO_SCHEDULING_STATE;
            });

            $scheduled = $temporalScheduleRegister->filter(function ($temporalSchedule) {
                return $temporalSchedule->state == ScheduleStates::SCHEDULED_STATE;
            });

            if ($available->count() || $temporalScheduleRegister->isEmpty()) {
                return true;
            } else if (!$available->count() && $scheduled->count()) {
                return false;
            }

            // if(empty($temporalScheduleRegister->toArray())){ // si esta vacio es decir la agenda esta disponible
            //     return true;
            // } else {
            //    // Filtrar las citas que corresponden al cliente
            //     $to_client = $temporalScheduleRegister->filter(function ($schedule) use ($client_id) {
            //         return $schedule->client_id != $client_id;
            //     });

            //     if ($to_client->isNotEmpty()) {
            //         // Hay citas para este cliente
            //         return false;
            //     }else{
            //        return  true;
            //     }
            // }

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    /* Método que realiza la creación o actualización del registro en TemporalSchedule,
    ** los campos que se toman para actualizar el registro son doctor_id, start_date, client_id y consulting_room_id
    */
    public static function saveOrUpdateSchedule(
        $doctor_id,
        $start_date,
        $end_date,
        $newState,
        $procedure_id,
        $speciality_id,
        $campaign_id,
        $consulting_room_id,
        $client_id,
        $rrhh_id,
        $is_extra_schedule,
        $schedule_id
    )
    {

        DB::beginTransaction();
        try{
            $update =  self::updateOrCreate(
                [
                    "doctor_id" => $doctor_id,
                    "start" => $start_date,
                    // "client_id" => $client_id,
                    "consulting_room_id" => $consulting_room_id,
                ],
                [
                    "doctor_id" => $doctor_id,
                    "start" => $start_date,
                    "end" => $end_date,
                    "state" => $newState['id'],
                    "procedure_id" => $procedure_id,
                    "speciality_id" => $speciality_id,
                    "campaign_id" => $campaign_id,
                    "consulting_room_id" => $consulting_room_id,
                    "client_id" => $client_id,
                    "rrhh_id" => $rrhh_id,
                    'is_extra_schedule' => $is_extra_schedule,
                    "schedule_id" => $schedule_id
                ]
            );
            DB::commit();
            return $update;
        } catch (\Throwable $th){
            DB::rollBack();
            throw $th;
        }
    }
}
