<?php

namespace App\Managers;

use App\BackofficeTask;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TemporalSchedule;
use App\Models\TypeProgramming;
use App\Services\ServinteService;
use App\Enums\ScheduleStates;
use App\Models\DoctorSchedule;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\PendingSchedule;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PendingSchedulesManager
{
    private $servinteService;

    public function __construct()
    {

    }


    public function syncDoctorSchedules($doctor_data)
    {
        try {
            $this->servinteService = new ServinteService();
            $servinteSchedules = $this->servinteService->getServinteSchedules($doctor_data); //obtengo las agendas a sociadas a cada medico 
            if (isset($servinteSchedules->data) && $servinteSchedules->data->count() > 0) {
                foreach ($servinteSchedules->data as $servSchedule) {   //recorro cada agenda recibida desde servinte
                    $formatted_data = $this->validateExistsProperties($servSchedule); //  funcion valido y creo los datos que no existen
                    if (isset($servSchedule->id_cita)) {         //si la cita tiene un id_cita  busco  en la tabla schedule   por el appointment_code
                        $schedule = Schedule::where('appointment_code', $servSchedule->id_cita)->first();
                        if (!$schedule) {                                          //si no existe creo el  registro
                            $temp_schedule = TemporalSchedule::create([                       // creo un registro temporal en TemporalSchedule y la guarda
                                'doctor_id' => $formatted_data['doctor']->id,
                                'start' => $servSchedule->f_cita . ' ' . $servSchedule->h_cita,
                                'end' => $servSchedule->f_cita . ' ' . $servSchedule->h_final,
                                'state' => ScheduleStates::SCHEDULED_STATE,
                                //procedure_id (Solo obtengo la id del productoservicio)
                                'procedure_id' => $formatted_data['procedure']->id,
                                'speciality_id' => $formatted_data['speciality']->id,
                                'campaign_id' => 1,
                                'consulting_room_id' => $formatted_data['consulting_room']->id,
                                'schedule_id' => null,
                                'user_delete' => null,
                                'tipo_programacion_code' => null,
                                'client_id' => $servSchedule->identificacion,
                                'rrhh_id' => 1,
                                'is_extra_schedule' => 0,
                            ]);
                            Log::info("Se ha creado el temporal schedule {$temp_schedule->id} con éxito");
                            if ($temp_schedule) {
                                $new_schedule = Schedule::create([                 //creo la nueva agenda principal siempre y cuando este en temporal_schedule se va crear el registro real 
                                    'appointment_code' => $servSchedule->id_cita,
                                    'fechasolicitudcita' => $servSchedule->f_cita,
                                    'doctor_id' => $temp_schedule->doctor_id,
                                    'start'  => $temp_schedule->start,
                                    'end' => $temp_schedule->end,
                                    'state' => ScheduleStates::SCHEDULED_STATE,
                                    //procedure_id (Solo obtengo la id del productoservicio)
                                    'procedure_id' => $formatted_data['procedure']->id,
                                    'speciality_id' => $temp_schedule->speciality_id,
                                    'consulting_room_id' => $temp_schedule->consulting_room_id,
                                    'campaign_id' => 1,
                                    'client_id' => $servSchedule->identificacion,
                                    'mode_id' => $formatted_data['mode']->id,
                                    'meeting_type_id' => $formatted_data['meeting_type']->id,
                                    //procedure_type_id (no viene en la respuesta de servinte)
                                    'programming_type_id' => $formatted_data['programming_type']->id,
                                    //meeting_sub_type_id (no viene en la respuesta de servinte)
                                    'procedure' => $formatted_data['procedure']->procedure_type,
                                    'meeting_sub_type_id' => 21,
                                    'rrhh_id' => 1,
                                    'is_extra_schedule' => 0,
                                    'patientName' => $servSchedule->n_paciente
                                ]);
                                //Se asocia el temporal schedule al nuevo schedule creado
                                $temp_schedule->schedule_id = $new_schedule->id;
                                $temp_schedule->save();
                                Log::info("Se ha creado el schedule {$new_schedule->id} y se ha asociado al temporal schedule {$temp_schedule->id} con éxito");
                            }
                        }
                    } else {
                        //Se consulta en la tabla doctor_schedules por fecha, horas, doctor.code y consulting_room.code
                        $doctor_schedule = DoctorSchedule::with(['doctor', 'consulting_room'])
                            ->whereHas('doctor', function ($query) use ($servSchedule) {
                                $query->where('code', $servSchedule->c_medico);
                            })
                            ->whereDate('date', $servSchedule->f_cita)
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.start')) >= ?", [$servSchedule->h_cita])
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.end')) <= ?", [$servSchedule->h_final])
                            ->first();

                        if (!$doctor_schedule) {
                            $pend_schedule = PendingSchedule::create([
                                'doctor_id' => $formatted_data['doctor']->id,
                                'speciality_id' => $formatted_data['speciality']->id,
                                'consulting_room_id' => $formatted_data['consulting_room']->id,
                                'date' => $servSchedule->f_cita,
                                'hour_start' => $servSchedule->h_cita,
                                'hour_end' => $servSchedule->h_fianal,
                                'state' => "pendiente",
                                'extra' => json_encode($servSchedule),
                            ]);
                            Log::info("Se ha creado el pending schedule {$pend_schedule} con éxito");
                        } else {
                            $sch_data = array(
                                'day' => $servSchedule->dia,
                                'end' => $servSchedule->h_final,
                                'start' => $servSchedule->h_cita
                            );
                            $doctor_schedule->consulting_room_id = $formatted_data['consulting_room']->id;
                            $doctor_schedule->data = json_encode($sch_data);
                            $doctor_schedule->date = $servSchedule->f_cita;
                            $doctor_schedule->type_programming = $formatted_data['type_programming']->id;
                            if($doctor_schedule->save()){
                                Log::info("Se ha actualizado el doctor_schedule {$doctor_schedule->id} con éxito");
                               $tmp_schedule = TemporalSchedule::with('doctor')
                                ->whereHas('doctor', function ($query) use ($servSchedule) {
                                    $query->where('code', $servSchedule->c_medico);
                                })
                                ->whereDate('start', $servSchedule->f_cita + ' ' + $servSchedule->h_cita)
                                ->whereDate('end', $servSchedule->f_cita  + ' ' + $servSchedule->h_final)
                                ->whereNotNull('schedule_id')
                                ->first();

                                $tmp_schedule->state = ScheduleStates::CANCEL_SYNC_STATE;

                                if($tmp_schedule->save()){
                                    Log::info("Se ha actualizado el estado de temporal_schedule {$tmp_schedule->id} con éxito");
                                   $sch = Schedule::find($tmp_schedule->schedule_id);
                                   if($sch){
                                    $sch->state = ScheduleStates::CANCEL_SYNC_STATE;
                                    $sch->save();
                                    Log::info("Se ha actualizado el estado del schedule {$sch->id} con éxito");
                                   }
                                };

                            }
                            Log::info("Se ha actualizado el doctor_schedule {$doctor_schedule->id} con éxito");
                        }
                    }
                }
            } else {
                Log::info('No se han encontrado registros de agendas al consultar servinte');
            }
            return ["message" => "Se han realizado las tareas de sincronización de agenda con éxtio", "status" => "200"];
        } catch (Exception $ex) { 
            Log::error('Ha ocurrido un error al intentar sincronizar una agenda: sync-1 ', $ex);
            throw new Exception(json_encode($ex), Response::HTTP_BAD_REQUEST);
        }
    }

    //Se asegura que los datos relacionados con la agenda existan en base de datos si no existe los crea
    private function validateExistsProperties($servSchedule)
    {
      
        //c_especialidad
        $speciality = SpecialityService::where('code', $servSchedule->c_especialidad)->first();
        if (!$speciality) {
            $speciality = SpecialityService::create([
                'name' => $servSchedule->n_especialidad,
                'code' => $servSchedule->c_especialidad,
                'campaign_id' => 1,
            ]);
            Log::info("Se ha creado la speciality {$speciality->id} con éxito");
        }
        //c_consultorio
        $consulting_room = ConsultingRoom::where('code', $servSchedule->c_consultorio)->first();
        if (!$consulting_room) {
            $consulting_room = ConsultingRoom::create([
                'name' => $servSchedule->n_consultorio,
                'code' => $servSchedule->c_consultorio,
                'campaign_id' => 1,
            ]);
            Log::info("Se ha creado el consulting_room {$consulting_room->id} con éxito");
        }
        //c_medico
        $doctor = Doctor::where('code', $servSchedule->c_medico)->first();
        //c_modalidad
        $mode = Resource::where(['code', $servSchedule->c_modalidad], ['resource_category_id', 6])->first();
        //t_agenda
        $meeting_type = Resource::where(['code', $servSchedule->t_agenda], ['resource_category_id', 9])->first();
        //c_tipo_programacion
        $type_programming_by_code = TypeProgramming::where('code', $servSchedule->c_tipoprogramacion)->first();
        $type_programming_by_duration = TypeProgramming::where('duration', Carbon::createFormTimeString($servSchedule->duracion)->format('H:i'))->first();
        $type_programming = ($type_programming_by_code) ? $type_programming_by_code : $type_programming_by_duration;
        if (!$type_programming) {
            $type_programming = TypeProgramming::create([
                'full_name' => $servSchedule->n_tipoprogramacion ?? '',   
                'code' => $servSchedule->c_tipoprogramacion ?? '',
                'duration' => $servSchedule->duracion ?? '00:30',
            ]);
            if($type_programming->name || $type_programming->code){
                BackofficeTask::create([
                    'description' => 'Tipo de programación a homologar',
                    'item_type' => 'type_programming',
                    'item_code' => $type_programming->code ?? 'N/A'
                ]);
            }
            Log::info("Se ha creado el type_programming {$type_programming->id} con éxito");
        }
        //c_productoservicio
        $procedure = Procedure::where('code', $servSchedule->c_productoservicio)->first();
          if(!$procedure){
              $procedure = Procedure::create([
                  'name' => $servSchedule->c_productoservicio,
                  'code' => $servSchedule->c_productoservicio,
                  'cups' => $servSchedule->c_productoservicio,
                  'tipo_cita_id' => 0,
                  'procedure_type' => '27',
                  'observation' => 'Procedimiento pendiente a homologar'
              ]);
              if($procedure){
                BackofficeTask::create([
                    'description' => 'Procedimiento pendiente a homologar',
                    'item_type' => 'procedure',
                    'item_code' => $procedure->code
                ]);
              }
          }

        return [
            "speciality" => $speciality,
            "consulting_room" => $consulting_room,
            "doctor" => $doctor,
            "type_programming" => $type_programming,
            "mode" => $mode,
            "meeting_type" => $meeting_type,
            "procedure" => $procedure
        ];
    }
}
