<?php

namespace App\Managers;

use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use App\Models\BackofficeTask;
use App\Models\ConsultingRoom;
use App\Models\Resource;
use App\Models\TypeProgramming;
use App\Models\SpecialityService;
use App\Models\Procedure;
use App\Services\ServinteService;
use App\Utils\DateTimeMap;
use App\Utils\Helpers;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Managers\PendingSchedulesManager;
use Illuminate\Support\Facades\DB;



class SycnScheduleManager
{
    public $servinteService;

    public function __construct(ServinteService $servinteService) {
        $this->servinteService = $servinteService;
    }


    /**
     * Gestiona en tiempo real las agendas ocupadas por servinte por dia
     * para no mostrar agenda duplicada.
     */
    public function syncrOnTime($data){

        try {
            DB::beginTransaction();
            $params = [
                "codigoMedico"       => $data['codigoMedico'],
                "codigoEspecialidad" => $data['codigoEspecialidad'] ?? "",
                "fechaInicial"       => $data['fecha_inicio'],
                "fechaFinal"         => $data['fecha_fin'],
            ];
    
            $data_servinte = $this->servinteService->getServinteSchedules($params);
            $filtered_servinte = [];
            if(!empty($data_servinte)){
                $filtered_servinte = array_filter($data_servinte, function ($item) {
                    return !is_null($item['id_cita']);
                });
    
                if(!empty($filtered_servinte)){
                //Log::info("Existe informacion filtrada");
                    foreach ($filtered_servinte as $servSchedule) {
                       
                        $formatted_data = self::validateExistsProperties($servSchedule);
                        $search = [
                            'doctor_id'     => $data['doctor_id'],
                            'start'         => $servSchedule['f_cita'].' '.$servSchedule['h_cita'],
                            'end'           => $servSchedule['f_cita'].' '.$servSchedule['h_final'],
                            'state'         => 12,
                            'speciality_id' => $formatted_data['speciality']->id,
                        ];
                        
                        $create = array_merge($search, [
                            'procedure_id'   => $formatted_data['procedure']->id,
                            'campaign_id'    => 1,
                            'consulting_room_id' => $formatted_data['consulting_room']->id,
                            'schedule_id'    => null,
                            'user_delete'    => null,
                            'tipo_programacion_code' => null,
                            'client_id'      => $servSchedule['identificacion'],
                            'rrhh_id'        => 1,
                            'is_extra_schedule' => 0,
                        ]);
                        
                        $temp_schedule = TemporalSchedule::firstOrCreate($search, $create);
                        
        
                        if ($temp_schedule) {
                            $new_schedule = Schedule::firstOrCreate(
                                ['appointment_code' => $servSchedule['id_cita']],
                                [
                                    'appointment_code' => $servSchedule['id_cita'],
                                    'fechasolicitudcita' => $servSchedule['f_cita'],
                                    'doctor_id' => $temp_schedule->doctor_id,
                                    'start'  => $temp_schedule->start,
                                    'end' => $temp_schedule->end,
                                    'state' => 13,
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
                    
                }
                
            }
            DB::commit();
            return true;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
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

}
