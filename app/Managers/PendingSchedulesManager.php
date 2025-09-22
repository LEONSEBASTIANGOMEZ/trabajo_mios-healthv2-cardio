<?php

namespace App\Managers;

use App\Models\BackofficeTask;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TemporalSchedule;
use App\Models\TypeProgramming;
use App\Models\DoctorSchedule;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\PendingSchedule;
use App\Services\ServinteService;
use App\Enums\ScheduleStates;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class PendingSchedulesManager
{
    private $servinteService;

    public function __construct() {}

    /**
     * Se encarga de realizar la sincronización de las agendas en soul para igualarlas a las de servinte
     * @author:  Yulisa Jiménez
     * Fecha creación:  2025/05/11
     * @param doctor_data  información necesaria para obtener las agendas de un doctor desde servinte
     * @return array
     */
    public function syncDoctorSchedules($doctor_data)
    {
        DB::beginTransaction();
        try {
            $this->servinteService = new ServinteService();
            //obtener las agendas desde servinte asociadas a cada médico 
            $servinteResponse = $this->servinteService->getServinteSchedules($doctor_data);
            $servinteSchedules = $servinteResponse ?? [];
            $servSchedules = $this->unifySchedules($servinteSchedules);
            if (isset($servSchedules) && count($servSchedules) > 0) {
                //se recorre cada agenda recibida desde servinte
                foreach ($servSchedules as $servSchedule) {
                    //Esta función retorna la información de las propiedades (doctor, especialidad, consultorio, etc.) que tiene una agenda, si no encuentra algúna la crea
                    $formatted_data = $this->validateExistsProperties($servSchedule);
                    //si la agenda cuenta con un id_cita y esta tiene un valor busca en la tabla schedule por el appointment_code
                    if (isset($servSchedule['id_cita'])) {
                        $schedule = Schedule::where('appointment_code', $servSchedule['id_cita'])->first();
                        //Si no existe se crea una nueva agenda temporal (temporal_schedule)
                        if (!$schedule) {
                            $temp_schedule = TemporalSchedule::create([
                                'doctor_id' => $formatted_data['doctor']->id,
                                'start' => $servSchedule['f_cita'] . ' ' . $servSchedule['h_cita'],
                                'end' => $servSchedule['f_cita'] . ' ' . $servSchedule['h_final'],
                                'state' => ScheduleStates::SCHEDULED_STATE,
                                'procedure_id' => $formatted_data['procedure']->id,
                                'speciality_id' => $formatted_data['speciality']->id,
                                'campaign_id' => 1,
                                'consulting_room_id' => $formatted_data['consulting_room']->id,
                                'schedule_id' => null,
                                'user_delete' => null,
                                'tipo_programacion_code' => null,
                                'client_id' => $servSchedule['identificacion'],
                                'rrhh_id' => 1,
                                'is_extra_schedule' => 0,
                            ]);
                            $temp_schedule->save();
                            //Log::info("Se ha creado el temporal schedule {$temp_schedule->id} con éxito");
                            //Si se creo la agenda temporal se crea la agenda en (schedule)
                            if ($temp_schedule) {
                                $new_schedule = Schedule::create([
                                    'appointment_code' => $servSchedule['id_cita'],
                                    'fechasolicitudcita' => $servSchedule['f_cita'],
                                    'doctor_id' => $temp_schedule->doctor_id,
                                    'start'  => $temp_schedule->start,
                                    'end' => $temp_schedule->end,
                                    'state' => ScheduleStates::CONFIRMED_STATE,
                                    'procedure_id' => $formatted_data['procedure']->id,
                                    'speciality_id' => $temp_schedule->speciality_id,
                                    'consulting_room_id' => $temp_schedule->consulting_room_id,
                                    'campaign_id' => 1,
                                    'client_id' => $servSchedule['identificacion'],
                                    'mode_id' => $formatted_data['mode']->id,
                                    'meeting_type_id' => $formatted_data['meeting_type']->id,
                                    'programming_type_id' => $formatted_data['type_programming']->id,
                                    'procedure' => $formatted_data['procedure']->procedure_type,
                                    'meeting_sub_type_id' => 21,
                                    'rrhh_id' => 1,
                                    'is_extra_schedule' => 0,
                                    'patientName' => $servSchedule['n_paciente']
                                ]);
                                //Se asocia el temporal_schedule al nuevo schedule creado
                                $new_schedule->save();
                                if ($new_schedule) {
                                    $temp_schedule->schedule_id = $new_schedule->id;
                                    $temp_schedule->save();
                                    //Log::info("Se ha creado el schedule {$new_schedule->id} y se ha asociado al temporal schedule {$temp_schedule->id} con éxito");
                                }
                            }
                        }
                    } else { //Si id_cita No tienen ningún valor ("")
                        //Se consulta en la tabla doctor_schedules por fecha, horas, doctor_code
                        $doctor_schedule = DoctorSchedule::with(['doctor'])
                            ->whereHas('doctor', function ($query) use ($servSchedule) {
                                $query->where('code', $servSchedule['c_medico']);
                            })
                            ->whereDate('date', $servSchedule['f_cita'])
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.start')) >= ?", [$servSchedule['h_cita']])
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.end')) <= ?", [$servSchedule['h_final']])
                            ->first();
                        //Si no se encuentra una agenda que coincida con los filtros, se crea un registro de agenda pendiente (pending_schedule)
                        if (!$doctor_schedule) {

                            $exisPendSchedule =  PendingSchedule::where([
                                'doctor_id' => $formatted_data['doctor']->id,
                                'speciality_id' => $formatted_data['speciality']->id,
                                'consulting_room_id' => $formatted_data['consulting_room']->id,
                                'type_programming_id' => $formatted_data['type_programming']->id,
                                'date' => $servSchedule['f_cita'],
                                'hour_start' => $servSchedule['h_cita'],
                                'hour_end' => $servSchedule['h_final'],
                                'day' => $servSchedule['dia'],
                            ])->first();

                            if (!$exisPendSchedule) {
                                $pend_schedule = PendingSchedule::create([
                                    'doctor_id' => $formatted_data['doctor']->id,
                                    'speciality_id' => $formatted_data['speciality']->id,
                                    'consulting_room_id' => $formatted_data['consulting_room']->id,
                                    'type_programming_id' => $formatted_data['type_programming']->id,
                                    'date' => $servSchedule['f_cita'],
                                    'hour_start' => $servSchedule['h_cita'],
                                    'hour_end' => $servSchedule['h_final'],
                                    'day' => $servSchedule['dia'],
                                    'state' => "pendiente",
                                    'extra' => $servSchedule,
                                ]);
                                //Log::info("Se ha creado el pending schedule {$pend_schedule->id} con éxito");
                            } else {
                                //Log::info("Ya existe un pending schedule con los mismos datos: ID {$exisPendSchedule->id}");
                            }
                        } else { //si se encuentra una agenda que coincida con los filtros
                            //Se actualiza el registro encontrado de la agenda del doctor con los datos de servinte (doctor_schedule)
                            $sch_data = array(
                                'day' => $servSchedule['dia'],
                                'end' => $servSchedule['h_final'],
                                'start' => $servSchedule['h_cita']
                            );
                            $doctor_schedule->consulting_room_id = $formatted_data['consulting_room']->id;
                            $doctor_schedule->data = $sch_data;
                            $doctor_schedule->date = $servSchedule['f_cita'];
                            $doctor_schedule->type_programming_id = $formatted_data['type_programming']->id;
                            if ($doctor_schedule->save()) { //Si la actualización se realizó correctamente.
                                //Log::info("Se ha actualizado el doctor_schedule {$doctor_schedule->id} con éxito");
                                //Se realizá la consulta de una agenda temporal (temporal_schedule) que coincida con los filtros
                                $tmp_schedule = TemporalSchedule::with('doctor')
                                    ->whereHas('doctor', function ($query) use ($servSchedule) {
                                        $query->where('code', $servSchedule['c_medico']);
                                    })
                                    ->where('start', $servSchedule['f_cita'] . ' ' . $servSchedule['h_cita'])
                                    ->where('end', $servSchedule['f_cita']  . ' ' . $servSchedule['h_final'])
                                    ->whereNotNull('schedule_id')
                                    ->first();
                                //si se encuentra una agenda temporal que coincida con los filtros se actualiza el estado
                                //de la agenda temporal al estado cancelada por sincronización.
                                if ($tmp_schedule != null) {
                                    $tmp_schedule->state = ScheduleStates::CANCEL_SYNC_STATE;
                                    if ($tmp_schedule->save()) { //Si la actualización de la agenda temporal se realizó.
                                        //Log::info("Se ha actualizado el estado de temporal_schedule {$tmp_schedule->id} con éxito");
                                        //Se consulta la agenda asociada a la agenda temporal y se actualiz su estado a cancelada por sincronización.
                                        $sch = Schedule::find($tmp_schedule->schedule_id);
                                        if ($sch) {
                                            $sch->state = ScheduleStates::CANCEL_SYNC_STATE;
                                            $sch->save();
                                            //Log::info("Se ha actualizado el estado del schedule {$sch->id} con éxito");
                                        }
                                    };
                                }
                            }
                            //Log::info("Se ha actualizado el doctor_schedule {$doctor_schedule->id} con éxito");
                        }
                        DB::commit();
                    }
                }
            } else {
                //Log::info('No se han encontrado registros de agendas al consultar servinte');
            }
            return ["message" => "Se han realizado las tareas de sincronización de agenda con éxtio", "status" => "200"];
        } catch (Exception $ex) {
            DB::rollBack();
            //Log::error('Ha ocurrido un error al intentar sincronizar una agenda: sync-1 ', ['exception' => $ex]);
            return ["message" => "Ha ocurrido un error al intentar sincronizar una agenda: sync-1 ", "status" => "500"];
        }
    }

    /**
     * Se asegura que los datos relacionados con la agenda existan en base de datos si no existe los crea
     * @author:  Yulisa Jiménez
     * Fecha creación:  2025/05/11
     * @param servSchedule  agenda de un doctor obtendia desde servinte
     * @return array
     */
    private function validateExistsProperties($servSchedule)
    {

        //c_especialidad
        $speciality = SpecialityService::where('code', $servSchedule['c_especialidad'])->first();
        if (!$speciality) {
            $speciality = SpecialityService::create([
                'name' => $servSchedule['n_especialidad'],
                'code' => $servSchedule['c_especialidad'],
                'campaign_id' => 1,
            ]);
            //Log::info("Se ha creado la speciality {$speciality->id} con éxito");
        }
        //c_consultorio
        $consulting_room = ConsultingRoom::where('code', $servSchedule['c_consultorio'])->first();
        if (!$consulting_room) {
            $location_id = (stripos($servSchedule['n_consultorio'], 'TORRE') !== false &&
                stripos($servSchedule['n_consultorio'], 'PISO') !== false)
                ? 2 : 1;
            $consulting_room = ConsultingRoom::create([
                'name' => $servSchedule['n_consultorio'],
                'code' => $servSchedule['c_consultorio'],
                'campaign_id' => 1,
                'location_id' => $location_id
            ]);
            //Log::info("Se ha creado el consulting_room {$consulting_room->id} con éxito");
        }
        //c_medico
        $doctor = Doctor::where('code', $servSchedule['c_medico'])->first();
        //c_modalidad
        $mode = Resource::where([['code', $servSchedule['c_modalidad']], ['resource_category_id', 6]])->first();
        //t_agenda
        $meeting_type = Resource::where([['code', $servSchedule['t_agenda']], ['resource_category_id', 9]])->first();

        //c_tipo_programacion
        $type_programming_by_code = TypeProgramming::where('code', $servSchedule['c_tipoprogramacion'])->first();
        $type_programming_by_duration = TypeProgramming::where('duration', Carbon::createFromTimeString($servSchedule['duracion'])->format('H:i'))->first();
        $type_programming = ($type_programming_by_code) ? $type_programming_by_code : $type_programming_by_duration;
        if (!$type_programming) {
            $type_programming = TypeProgramming::create([
                'full_name' => $servSchedule['n_tipoprogramacion'] ?? '',
                'code' => $servSchedule['c_tipoprogramacion'] ?? '',
                'duration' => $servSchedule['duracion'] ?? '00:30',
            ]);
            if ($type_programming->name || $type_programming->code) {
                BackofficeTask::create([
                    'description' => 'Tipo de programación a homologar',
                    'item_type' => 'type_programming',
                    'item_code' => $type_programming->code ?? 'N/A'
                ]);
            }
            //Log::info("Se ha creado el type_programming {$type_programming->id} con éxito");
        }
        //c_productoservicio
        $procedure = Procedure::where('code', $servSchedule['c_productoservicio'])->first();
        if (!$procedure) {
            $procedure = Procedure::create([
                'name' => $servSchedule['c_productoservicio'],
                'code' => $servSchedule['c_productoservicio'],
                'cups' => $servSchedule['c_productoservicio'],
                'tipo_cita_id' => 0,
                'procedure_type' => '27',
                'observation' => 'Procedimiento pendiente a homologar'
            ]);
            if ($procedure) {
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

    /**
     * Unifica las agendas que compartan información de servinte dandole prioridad a aquellas cuyo valor de id_cita no es nulo
     * @author:  Yulisa Jiménez
     * Fecha creación:  2025/05/20
     * @param schedules  agendas de servinte de un doctor
     * @return array
     */
    private function unifySchedules(array $schedules)
    {
        return collect($schedules)
            ->groupBy(function ($item) {
                return implode('_', [
                    $item['f_cita'],
                    $item['h_cita'],
                    $item['h_final'],
                    $item['duracion'],
                    $item['c_medico'],
                    $item['c_especialidad'],
                ]);
            })
            ->map(function (Collection $group) {
                return $group->sortByDesc(function ($item) {
                    return $item['id_cita'] !== null ? 1 : 0;
                })->first();
            })
            ->values()
            ->all();
    }
}
