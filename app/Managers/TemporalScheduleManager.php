<?php

namespace App\Managers;

use App\Mail\AppointmentConfirmation;
use App\Models\Campaign;
use App\Models\ConsultingRoom;
use App\Models\History;
use App\Models\Parameter;
use App\Models\Procedure;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use App\Services\NotificationService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TemporalScheduleManager
{
    /**
     * Buscando estado, de tal manera que se compranda mejor el código y las acciones realizadas
     */
    public static function statusRequired($state, $filter = 'name')
    {
        //Lista de estados (confirmando que estado se esta utilizando)
        $state_list =  Parameter::parameterTypeFilter([2,3])->get();
        $state_selected  = current($state_list->where($filter,$state)->toArray());

        return $state_selected;
    }

    /**
     * Undocumented function
     *
     * @param array $request
     * @param int|string $appointmentDocument
     * @return void
     */
    public static function agendaRegistration(array $request, $appointment_code)
    {
        DB::beginTransaction();
        try {
            date_default_timezone_set("America/Bogota");
            $rrhh_id = session('rrhh_id') ?? 1;

            $state_cancelada  =  self::statusRequired('Cancelada');
            $it_is_scheduled =  self::statusRequired('Agendado');
            $validateSchedule = TemporalSchedule::getTemporalSchedule(
                $request["doctor_id"],
                $request["consulting_room_id"],
                $request["start_date"],
                $request["programming_type_id"],
                $request["client_id"],
                $state_cancelada['id']
            );

            if($validateSchedule == false){
                return [
                    "message" => 'La agenda fue ocupada en el tiempo de selección.',
                    "status_code" => 400
                ];
            }

            $exist_schedule = Schedule::where('doctor_id',$request["doctor_id"])
            ->where('start',$request["start_date"])
            ->whereIn('procedure_id',$request["procedure_id"])
            ->where('consulting_room_id',$request["consulting_room_id"])
            ->first();

            if(isset($exist_schedule)){
                return [
                    "message" => 'Ya tiene una cita asignada con el mismo doctor y mismo horario.',
                    "status_code" => 400
                ];
            }

            $Procedures = Procedure::whereIn('id', $request["procedure_id"]);
            $Procedures2 = clone $Procedures;
            $Procedures->get()
            ->each(function($procedure) use ($rrhh_id, $request, $it_is_scheduled, $appointment_code) {
                $campaign_id = $procedure->speciality_service->campaign_id;
                $end_date = TemporalSchedule::calculateEndDate($request["start_date"], $request["programming_type_id"]);

                /**Registra en la tabla temporal */
                TemporalSchedule::saveOrUpdateSchedule(
                    $request["doctor_id"],
                    $request["start_date"],
                    $end_date,
                    $it_is_scheduled,
                    $procedure->id,
                    $request["specialty_id"],
                    $campaign_id,
                    $request["consulting_room_id"],
                    $request["client_id"],
                    $rrhh_id
                );

                /** Registra la cita */
                $Schedule = new Schedule();
                $Schedule->doctor_id = $request["doctor_id"];
                $Schedule->appointment_code = $appointment_code;
                $Schedule->start = $request["start_date"];
                $Schedule->end = $end_date;
                $Schedule->state = $it_is_scheduled['id'];
                $Schedule->campaign_id = $campaign_id;
                $Schedule->client_id = $request["client_id"];
                $Schedule->procedure_id = $procedure->id;
                $Schedule->speciality_id = $request["specialty_id"];
                $Schedule->consulting_room_id = $request["consulting_room_id"];
                $Schedule->entity = $request["entity"] ?? "";
                $Schedule->date_client = $request["date_client"] ? date('Y-m-d H:i:s', strtotime("{$request["date_client"]}")) : null;
                $Schedule->first_date = $request["first_date"] ? date('Y-m-d H:i:s', strtotime("{$request["first_date"]}")) : null;
                $Schedule->mode_id = $request["mode_id"] ?? null;
                $Schedule->meeting_type_id = $request["meeting_type_id"] ?? null;
                $Schedule->procedure_type_id = $request["procedure_type_id"] ?? null;
                $Schedule->programming_type_id = $request["programming_type_id"] ?? null;
                $Schedule->meeting_sub_type_id = $request["meeting_sub_type_id"] ?? null;
                $Schedule->observations = $request["observations"] ?? null;
                $Schedule->other_information = $request["other_information"] ?? null;
                $Schedule->rrhh_id = $rrhh_id;
                $Schedule->fechasolicitaasignarcita = $request['fechasolicitaasignarcita'];
                $Schedule->fechaofrecimientocita = $request['fechaofrecimientocita'];
                $Schedule->fechasolicitudcita = $request['fechasolicitudcita'];
                $Schedule->save();

                /**Crea un historico de la cita guardada */
                $History = History::create([
                    'procedure_id'      => $procedure->id,
                    'doctor_id'         => $request["doctor_id"],
                    'data'              => $Schedule,
                    'tipification_id'   => $request["motivo"] ?? 3,
                    'observation'       => $request["observations"],
                    'user_id'           => $rrhh_id,
                    'state_id'          => $it_is_scheduled['id']
                ]);
            });

            $campaign = Campaign::find($request["sede"]);
            $consultingRoom = ConsultingRoom::find($request["consulting_room_id"]);

            return [
                "message" => 'La agenda se registro correctamente.',
                "status_code" => 200,
                "data" => [
                    'dataClient' => [
                        'first_name' => $request["first_name"],
                        'last_name' => $request["last_name"]
                    ],
                    'campaign_id' => $campaign->id,
                    'campaign_name' => $campaign->name,
                    'room_name' => $consultingRoom->name,
                    'start_date' => $request["start_date"],
                    'procedure_name' => $Procedures2->pluck("name")->join(", "),
                    'path_preparation' => $Procedures2->pluck("path_preparation")->toArray(),
                    'procedureId' => $request["procedure_id"],
                    'path_file_name' => $Procedures2->pluck("path_file_name")->toArray(),
                    'appointment_code' => $appointment_code
                ]
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return [
                "message" => "Ocurrio un error al intentar crear el recurso. ",
                "error" => $th,
                "status_code" => 500
            ];
        }
        DB::commit();
    }
}
