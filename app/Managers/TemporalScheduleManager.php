<?php

namespace App\Managers;

use App\Mail\AppointmentConfirmation;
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
        $state_list = $state_list->original;
        $state_selected  = current($state_list->where($filter,$state)->toArray());

        return $state_selected;
    }

    public static function agendaRegistration(array $request)
    {
        try {
            DB::beginTransaction();
            date_default_timezone_set("America/Bogota");
            $doctor_id = $request["doctor_id"];
            $consulting_room_id = $request["consulting_room_id"];
            $start_date = $request["start_date"];
            $programming_type_id = $request["programming_type_id"];
            $specialty_id = $request["specialty_id"];
            $client_id = $request["client_id"];
            $rrhh_id = session('rrhh_id') ?? 1;
            $procedure_id = $request["procedure_id"];

            $state_cancelada  =  self::statusRequired('Cancelada');
            $it_is_scheduled =  self::statusRequired('Agendado');
            $validateSchedule = TemporalSchedule::getTemporalSchedule($doctor_id,$consulting_room_id,$start_date,$programming_type_id,$client_id,$state_cancelada['id']);
            $end_date = TemporalSchedule::calculateEndDate($start_date,$programming_type_id);

            if($validateSchedule == false){
                return [
                    "message" => 'La agenda fue ocupada en el tiempo de selección.',
                    "status_code" => 400
                ];
            }

            $Procedure = Procedure::where('id',$procedure_id)->first();
            $campaign_id = $Procedure->speciality_service->campaign_id;

            /**Registra en la tabla temporal */
            TemporalSchedule::saveOrUpdateSchedule($doctor_id, $start_date, $end_date, $it_is_scheduled, $procedure_id,$specialty_id,$campaign_id,$consulting_room_id, $client_id, $rrhh_id);


            $exist_schedule = Schedule::where('doctor_id',$doctor_id)
            ->where('start',$start_date)
            ->where('procedure_id',$procedure_id)
            ->where('consulting_room_id',$consulting_room_id)
            ->first();

            if(isset($exist_schedule)){
                return [
                    "message" => 'Ya tiene una cita asignada con el mismo doctor y mismo horario.', "status_code" => 400
                ];
            }

            /** Registra la cita */
            $Schedule = new Schedule();
            $Schedule->doctor_id = $doctor_id;
            $Schedule->start = $start_date;
            $Schedule->end = $end_date;
            $Schedule->state = $it_is_scheduled['id'];
            $Schedule->campaign_id = $campaign_id;
            $Schedule->client_id = $client_id;
            $Schedule->procedure_id = $procedure_id;
            $Schedule->speciality_id = $specialty_id;
            $Schedule->consulting_room_id = $consulting_room_id;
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
            $Schedule->save();


            /**Crea un historico de la cita guardada */
            $History = History::create([
                // 'client_id'         => $request->client_id,
                'procedure_id'      => $procedure_id,
                'doctor_id'         => $doctor_id,
                'data'              => $Schedule,
                'tipification_id'   => $request["motivo"] ?? 3,
                'observation'       => $request["observations"],
                'user_id'           => $rrhh_id,
                'state_id'          => $it_is_scheduled['id']
            ]);

            $procedureId = $request["procedure_id"];


            $room_name = $Schedule->consulting_room->name;
            $campaign_name = $Schedule->consulting_room->campaign->name;
            $procedure_name = $Schedule->procedure->name;
            $path_preparation = $Procedure->path_preparation;
            $path_file_name = $Procedure->path_file_name;
            $dataClient = [
                'first_name' => $request["first_name"],
                'last_name' => $request["last_name"]
            ];


            /**Email Notification Begin Code */
            $to = [];
            array_push($to, $request["email"]);
            $cc = [];
            $cco = [];
            $subject = 'Cita Agendada';
            $body = (new AppointmentConfirmation(
                $dataClient,
                $campaign_id,
                $campaign_name,
                $room_name,
                $start_date,
                $procedure_name,
                $path_preparation,
                $procedureId
            ))->render();
            $document = [];
            if ($path_preparation!=  null)
                $document[] = ['file' => Storage::get($path_preparation), 'name' => $path_file_name];

            /**Sms Notification Begin Code*/
            // switch ($campaign_id) {
            //     case 1:
            //         if($temporalScheduleMail->speciality_service->id == 10){
            //             break;
            //         }
            //         if($temporalScheduleMail->consulting_room->location == null){
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }else{
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }
            //         break;
            //     case 2:
            //         if($temporalScheduleMail->procedure_id == GlobalVariableUtil::TELECONSULTA){
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina se Programo por Teleconsulta '. $temporalScheduleMail->start;
            //         }else if($temporalScheduleMail->consulting_room->location == null){
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 30 minutos antes de la hora';
            //         }else{
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 30 minutos antes de la hora';
            //         }
            //         break;
            //     case 3:
            //         if($temporalScheduleMail->consulting_room->location == null){
            //         $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en consultorios Office Park '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }else{
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en consultorios Office Park sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }
            //         break;
            //     default:
            //         if($temporalScheduleMail->consulting_room->location == null){
            //         $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }else{
            //             $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
            //         }
            //         break;
            // }

            // $toSms = [];
            // array_push($toSms, $dataClient['mobile1']);
            // array_push($toSms, $dataClient['mobile2']);

            try {
                if($specialty_id != 10){
                    (new NotificationService)->sendEmail($body, $subject, $to, $cc, $cco, $document);
                }
            } catch (\Throwable $th) {
                Log::error('Ocurrio un error al intentar enviar el email: ' . $th);
            }

            // try {
            //     if($temporalScheduleMail->speciality_service->id != 10){
            //         $this->notificationServices->sendSms($toSms, $bodySms, 1);
            //     }
            // } catch (\Throwable $th) {
            //     Log::error('Ocurrio un error al intentar enviar el sms: ' . $th);
            // }
            DB::commit();
            return [
                "message" => 'La agenda se registro correctamente.',
                "status_code" => 200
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
    }
}
