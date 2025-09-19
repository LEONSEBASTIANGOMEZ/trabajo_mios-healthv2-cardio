<?php

namespace App\Managers;

use App\Models\BackofficeTask;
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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class PendingSchedulesManager
{
    private $servinteService;

    public function __construct() {}

    /**
     * Sincroniza las agendas de los doctores entre Soul y Servinte.
     */
    public function syncDoctorSchedules($doctor_data)
    {
        DB::beginTransaction();
        try {
            $this->servinteService = new ServinteService();
            $servinteResponse = $this->servinteService->getServinteSchedules($doctor_data);
            $servinteSchedules = $servinteResponse ?? [];
            $servSchedules = $this->unifySchedules($servinteSchedules);

            if (isset($servSchedules) && count($servSchedules) > 0) {
                foreach ($servSchedules as $servSchedule) {
                    $formatted_data = $this->validateExistsProperties($servSchedule);

                    // Si la agenda tiene id_cita
                    if (isset($servSchedule['id_cita'])) {
                        $schedule = Schedule::where('appointment_code', $servSchedule['id_cita'])->first();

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
                            Log::info("TemporalSchedule creado: {$temp_schedule->id}");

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
                                Log::info("Schedule creado: {$new_schedule->id}");

                                if ($new_schedule) {
                                    $temp_schedule->schedule_id = $new_schedule->id;
                                    $temp_schedule->save();
                                    Log::info("TemporalSchedule actualizado con schedule_id: {$temp_schedule->id}");
                                }
                            }
                        }
                    } else {
                        // Si no tiene id_cita
                        $doctor_schedule = DoctorSchedule::with(['doctor'])
                            ->whereHas('doctor', function ($query) use ($servSchedule) {
                                $query->where('code', $servSchedule['c_medico']);
                            })
                            ->whereDate('date', $servSchedule['f_cita'])
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.start')) >= ?", [$servSchedule['h_cita']])
                            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.end')) <= ?", [$servSchedule['h_final']])
                            ->first();
                        Log::info("doctor_schedule existe: {$doctor_schedule->id}");

                        if (!$doctor_schedule) {
                            $exisPendSchedule = PendingSchedule::where([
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
                                    'extra' => json_encode($servSchedule),
                                ]);
                                Log::info("PendingSchedule creado: {$pend_schedule->id}");
                            } else {
                                Log::info("PendingSchedule ya existe: {$exisPendSchedule->id}");
                            }
                        } else {
                            // Actualiza doctor_schedule
                            Log::info("DoctorSchedule existe: {$doctor_schedule->id}");
                            $sch_data = [
                                'day' => $servSchedule['dia'],
                                'end' => $servSchedule['h_final'],
                                'start' => $servSchedule['h_cita']
                            ];
                            $doctor_schedule->consulting_room_id = $formatted_data['consulting_room']->id;
                            $doctor_schedule->data = $sch_data;
                            $doctor_schedule->date = $servSchedule['f_cita'];
                            $doctor_schedule->type_programming_id = $formatted_data['type_programming']->id;

                            try {
                                if ($doctor_schedule->save()) {
                                    Log::info("DoctorSchedule actualizado: {$doctor_schedule->id}");

                                    $tmp_schedule = TemporalSchedule::with('doctor')
                                        ->whereHas('doctor', function ($query) use ($servSchedule) {
                                            $query->where('code', $servSchedule['c_medico']);
                                        })
                                        ->where('start', $servSchedule['f_cita'] . ' ' . $servSchedule['h_cita'])
                                        ->where('end', $servSchedule['f_cita']  . ' ' . $servSchedule['h_final'])
                                        ->whereNotNull('schedule_id')
                                        ->first();

                                    if ($tmp_schedule != null) {
                                        $tmp_schedule->state = ScheduleStates::CANCEL_SYNC_STATE;
                                        if ($tmp_schedule->save()) {
                                            Log::info("TemporalSchedule cancelado por sincronización: {$tmp_schedule->id}");

                                            $sch = Schedule::find($tmp_schedule->schedule_id);
                                            if ($sch) {
                                                $sch->state = ScheduleStates::CANCEL_SYNC_STATE;
                                                $sch->save();
                                                Log::info("Schedule cancelado por sincronización: {$sch->id}");
                                            }
                                        }
                                    }
                                } else {
                                    Log::info("DoctorSchedule no actualizado: {$doctor_schedule->id}");
                                }
                            } catch (\Exception $e) {
                                Log::error("Error al guardar DoctorSchedule: {$doctor_schedule->id}", ['exception' => $e]);
                            }
                        }
                        DB::commit();
                    }
                }
            } else {
                Log::info('No se han encontrado registros de agendas al consultar servinte');
            }
            DB::commit();
            return ["message" => "Sincronización de agenda exitosa", "status" => "200"];
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error('Error al sincronizar agenda: sync-1', ['exception' => $ex]);
            return ["message" => "Error al sincronizar agenda: sync-1", "status" => "500"];
        }
    }

    /**
     * Valida y crea las propiedades relacionadas con la agenda si no existen.
     */
    private function validateExistsProperties($servSchedule)
    {
        // Especialidad
        $speciality = SpecialityService::where('code', $servSchedule['c_especialidad'])->first();
        if (!$speciality) {
            $speciality = SpecialityService::create([
                'name' => $servSchedule['n_especialidad'],
                'code' => $servSchedule['c_especialidad'],
                'campaign_id' => 1,
            ]);
            Log::info("SpecialityService creado: {$speciality->id}");
        }

        // Consultorio
        $consulting_room = ConsultingRoom::where('code', $servSchedule['c_consultorio'])->first();
        if (!$consulting_room) {
            $consulting_room = ConsultingRoom::create([
                'name' => $servSchedule['n_consultorio'],
                'code' => $servSchedule['c_consultorio'],
                'campaign_id' => 1,
            ]);
            Log::info("ConsultingRoom creado: {$consulting_room->id}");
        }

        // Médico
        $doctor = Doctor::where('code', $servSchedule['c_medico'])->first();

        // Modalidad
        $mode = Resource::where([['code', $servSchedule['c_modalidad']], ['resource_category_id', 6]])->first();

        // Tipo de agenda
        $meeting_type = Resource::where([['code', $servSchedule['t_agenda']], ['resource_category_id', 9]])->first();

        // Tipo de programación
        $type_programming_by_code = TypeProgramming::where('code', $servSchedule['c_tipoprogramacion'])->first();
        $type_programming_by_duration = TypeProgramming::where('duration', Carbon::createFromTimeString($servSchedule['duracion'])->format('H:i'))->first();
        $type_programming = ($type_programming_by_code) ? $type_programming_by_code : $type_programming_by_duration;
        if (!$type_programming) {
            $type_programming = TypeProgramming::create([
                'full_name' => $servSchedule['n_tipoprogramacion'] ?? '',
                'code' => $servSchedule['c_tipoprogramacion'] ?? '',
                'duration' => $servSchedule['duracion'] ?? '00:30',
            ]);
            Log::info("TypeProgramming creado: {$type_programming->id}");
            if ($type_programming->name || $type_programming->code) {
                BackofficeTask::create([
                    'description' => 'Tipo de programación a homologar',
                    'item_type' => 'type_programming',
                    'item_code' => $type_programming->code ?? 'N/A'
                ]);
                Log::info("BackofficeTask creado para TypeProgramming: {$type_programming->id}");
            }
        }

        // Procedimiento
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
            Log::info("Procedure creado: {$procedure->id}");
            if ($procedure) {
                BackofficeTask::create([
                    'description' => 'Procedimiento pendiente a homologar',
                    'item_type' => 'procedure',
                    'item_code' => $procedure->code
                ]);
                Log::info("BackofficeTask creado para Procedure: {$procedure->id}");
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
     * Unifica las agendas que compartan información de servinte.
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