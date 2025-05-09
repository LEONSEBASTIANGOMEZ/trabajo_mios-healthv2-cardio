<?php

namespace App\Managers;

use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TemporalSchedule;
use App\Models\TypeProgramming;
use App\Services\ServinteService;
use App\Enums\ScheduleStates;
use App\Models\Resource;
use Exception;
use Illuminate\Support\Facades\Log;

class PendingSchedulesManager
{
    private $servinteService;

    public function __construct(ServinteService $servinteService)
    {
        $this->servinteService = $servinteService;
    }


    public function syncDoctorSchedules($doctor_data)
    {
        try {
            $servinteSchedules = $this->servinteService->getServinteSchedules($doctor_data);

            foreach ($servinteSchedules as $servSchedule) {
                if (isset($servSchedule->id_cita)) {
                    $schedule = Schedule::where('appointment_code', $servSchedule->id_cita)->first();
                    if ($schedule->isEmpty()) {
                        $formatted_data = $this->validateExistsProperties($servSchedule);
                        $temp_schedule = TemporalSchedule::create([
                            'doctor_id' => $formatted_data['doctor']->id,
                            'start' => $servSchedule->f_cita . ' ' . $servSchedule->h_cita,
                            'end' => $servSchedule->f_cita . ' ' . $servSchedule->h_final,
                            'state' => ScheduleStates::SCHEDULED_STATE,
                            //procedure_id (Solo obtengo la id del productoservicio)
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
                        if ($temp_schedule) {
                            $new_schedule = Schedule::create([
                                'appointment_code' => $servSchedule->id_cita,
                                'fechasolicitudcita' => $servSchedule->f_cita,
                                'doctor_id' => $temp_schedule->doctor_id,
                                'start'  => $temp_schedule->start,
                                'end' => $temp_schedule->end,
                                'state' => ScheduleStates::SCHEDULED_STATE,
                                //procedure_id (Solo obtengo la id del productoservicio)
                                'speciality_id' => $temp_schedule->speciality_id,
                                'consulting_room_id' => $temp_schedule->consulting_room_id,
                                'campaign_id' => 1,
                                'client_id' => $servSchedule->identificacion,
                                'mode_id' => $formatted_data['mode']->id,
                                'meeting_type_id' => $formatted_data['meeting_type']->id,
                                //procedure_type_id (no viene en la respuesta de servinte)
                                'programming_type_id' => $formatted_data['programming_type']->id,
                                //meeting_sub_type_id (no viene en la respuesta de servinte)
                                'rrhh_id' => 1,
                                'is_extra_schedule' => 0,
                                'patientName' => $servSchedule->n_paciente
                            ]);
                        }
                    }
                } else {
                }
            }
        } catch (Exception $ex) {
            Log::error('Ha ocurrido un error al intentar sincronizar una agenda: ', $ex);
        }
    }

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
        }
        //c_consultorio
        $consulting_room = ConsultingRoom::where('code', $servSchedule->c_consultorio)->first();
        if (!$consulting_room) {
            $consulting_room = ConsultingRoom::create([
                'name' => $servSchedule->n_consultorio,
                'code' => $servSchedule->c_consultorio,
                'campaign_id' => 1,
            ]);
        }
        //c_medico
        $doctor = Doctor::where('code', $servSchedule->c_medico)->first();
        if (!$doctor) {
            $doctor = Doctor::create([
                'full_name' => $servSchedule->n_medico,
                'code' => $servSchedule->c_medico,
            ]);
        }
        //c_modalidad
        $mode = Resource::where(['code', $servSchedule->c_modalidad], ['resource_category_id', 6])->first();
        //t_agenda
        $meeting_type = Resource::where(['code', $servSchedule->t_agenda], ['resource_category_id', 9])->first();
        //c_tipo_programacion
        $type_programming = TypeProgramming::where('code', $servSchedule->c_tipoprogramacion)->first();
        if (!$type_programming) {
            $type_programming = TypeProgramming::create([
                'full_name' => $servSchedule->n_tipoprogramacion,
                'code' => $servSchedule->c_tipoprogramacion,
                'duration' => $servSchedule->duracion,
            ]);
        }
        //c_estado_cita 12 (Pendiente) 

        return [
            "speciality" => $speciality,
            "consulting_room" => $consulting_room,
            "doctor" => $doctor,
            "type_programming" => $type_programming,
            "mode" => $mode,
            "meeting_type" => $meeting_type
        ];
    }
}
