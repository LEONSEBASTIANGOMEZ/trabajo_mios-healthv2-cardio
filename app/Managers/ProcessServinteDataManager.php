<?php

namespace App\Managers;

use App\Mail\AppointmentConfirmation;
use App\Models\DoctorSchedule;
use App\Services\NotificationService;
use App\Services\ServinteService;
use App\utils\Helpers;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProcessServinteDataManager
{
    public static function normalStage(Request $request)
    {
        // $response = self::setAndSendToServinte($request, $request->duracioncita);

        // if (!$response->appointmentDocument) {
        //     throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
        // }

        // $registerResponse = TemporalScheduleManager::agendaRegistration($request->all(), $response->appointmentDocument);
        $registerResponse = TemporalScheduleManager::agendaRegistration($request->all(), "45345345");

        if($registerResponse["status_code"] == Response::HTTP_OK) {
            self::setAndSendEmail($request->correoelectronico, $registerResponse["data"]);
            unset($registerResponse["data"]);
        }

        return $registerResponse;
    }

    public static function segmentStage(Request $request)
    {
        $response = self::setAndSendToServinte($request, $request->duracioncita);

        if (!$response->appointmentDocument) {
            throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
        }

        $registerResponse = TemporalScheduleManager::agendaRegistration($request->all(), $response->appointmentDocument);

        if($registerResponse["status_code"] == Response::HTTP_OK) {
            self::setAndSendEmail($request->correoelectronico, $registerResponse["data"]);
            unset($$registerResponse["data"]);
        }

        return $registerResponse;
    }

    public static function multiProceduresStage(Request $request)
    {
        $validate = Validator::make($request->all(), [
            "doctor_schedule_ids" => "required|array",
            "doctor_schedule_ids.*" => "numeric|exists:doctor_schedules,id"
        ]);

        $durations = DoctorSchedule::with("typeProgramming:id,duration")
        ->whereIn("id", $request->doctor_schedule_ids)
        ->pluck("typeProgramming.duration");
        $totalDuration = Helpers::SumDurations($durations);

        $response = self::setAndSendToServinte($request, $totalDuration);

        if (!$response->appointmentDocument) {
            throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
        }

        $registerResponse = TemporalScheduleManager::agendaRegistration($request->all(), $response->appointmentDocument);

        if($registerResponse["status_code"] == Response::HTTP_OK) {
            self::setAndSendEmail($request->correoelectronico, $registerResponse["data"]);
            unset($$registerResponse["data"]);
        }

        return $registerResponse;
    }

    private static function setAndSendToServinte(Request $request, string $totalDuration)
    {
        $data = [
            "sede" => $request->sede,
            "sexo" => $request->sexo,
            "tipo" => $request->tipo,
            "barrio" => $request->barrio,
            "idcita" => $request->idcita,
            "celular" => $request->celular,
            "empresa" => $request->empresa,
            "nombre1" => $request->nombre1,
            "nombre2" => $request->nombre2,
            "urgente" => $request->urgente,
            "horacita" => $request->horacita,
            "telefono" => $request->telefono,
            "tipocita" => $request->tipocita,
            "apellido1" => $request->apellido1,
            "apellido2" => $request->apellido2,
            "direccion" => $request->direccion,
            "fechacita" => $request->fechacita,
            "localidad" => $request->localidad,
            "municipio" => $request->municipio,
            "ocupacion" => $request->ocupacion,
            "sedenueva" => $request->sedenueva,
            "valorcita" => "$request->valorcita",
            "tipousuario" => $request->tipousuario,
            "codigomedico" => $request->codigomedico,
            "codigopostal" => $request->codigopostal,
            "duracioncita" => $totalDuration,
            "nacionalidad" => $request->nacionalidad,
            "noprogramada" => $request->noprogramada,
            "codigorecurso" => $request->codigorecurso,
            "indicadorcita" => $request->indicadorcita[0],
            "observaciones" => $request->observaciones,
            "identificacion" => $request->identificacion,
            "paisresidencia" => $request->paisresidencia,
            "zonaresidencia" => $request->zonaresidencia,
            "citaasignadapor" => $request->citaasignadapor,
            "fechanacimiento" => $request->fechanacimiento,
            "tiporesponsable" => $request->tiporesponsable,
            "usuarioregistro" => $request->usuarioregistro,
            "citasolorecursos" => $request->citasolorecursos,
            "tipoprogramacion" => $request->tipoprogramacion,
            "consultoriomedico" => $request->consultoriomedico,
            "correoelectronico" => $request->correoelectronico,
            "nombreresponsable" => $request->nombreresponsable,
            "celularresponsable" => $request->celularresponsable,
            "codigoespecialidad" => $request->codigoespecialidad,
            "fechasolicitudcita" => self::formatDate($request->fechasolicitudcita),
            "nivelsocioeconomico" => $request->nivelsocioeconomico,
            "paisexpidedocumento" => $request->paisexpidedocumento,
            "telefonoresponsable" => $request->telefonoresponsable,
            "telefonosolicitante" => $request->telefonosolicitante,
            "observacionesrecurso" => $request->observacionesrecurso,
            "pacientesolicitacita" => $request->pacientesolicitacita,
            "citageneralespecifica" => $request->citageneralespecifica,
            "fechaofrecimientocita" => self::formatDate($request->fechaofrecimientocita),
            "parentescoresponsable" => $request->parentescoresponsable,
            "parentescosolicitante" => $request->parentescosolicitante,
            "codigoproductoservicio" => $request->codigoproductoservicio[0],
            "codigoubicacionrecurso" => $request->codigoubicacionrecurso,
            "entidadexpidedocumento" => $request->entidadexpidedocumento,
            "fechasolicitaasignarcita" => self::formatDate($request->fechasolicitaasignarcita),
            "identificacionresponsable" => $request->identificacionresponsable,
            "primerapellidoresponsable" => $request->primerapellidoresponsable,
            "segundoapellidoresponsable" => $request->segundoapellidoresponsable,
            "conceptofacturacionservicio" => $request->conceptofacturacionservicio[0],
            "nombresapellidossolicitante" => $request->nombresapellidossolicitante,
            "tipoidentificacionresponsable" =>$request->tipoidentificacionresponsable
        ];

        return (new ServinteService)->createAppointment($data);
    }

    private static function setAndSendEmail(string $email, array $data)
    {
        $to = [$email];
        $cc = [];
        $cco = [];
        $subject = 'Confirmación de la cita';
        $body = (new AppointmentConfirmation(
            $data['dataClient'],
            $data['campaign_id'],
            $data['campaign_name'],
            $data['room_name'],
            $data['start_date'],
            $data['procedure_name'],
            $data['path_preparation'],
            $data['procedureId']
        ))->render();
        $document = [];
        if ($data['path_preparation'] != null) {
            foreach ($data['path_preparation'] as $key => $path) {
                $exists = Storage::exists($path);
                if (!$exists) {
                    continue;
                }
                $document[] = ['file' => Storage::get($path), 'name' => $data['path_file_name'][$key]];
            }
        }

        try {
            (new NotificationService)->sendEmail($body, $subject, $to, $cc, $cco, $document);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar enviar el email: ' . $th);
        }
    }

    public static function formatDate(string $date)
    {
        $date = Carbon::createFromFormat("d/m/Y", $date);
        return $date->format("Y-m-d");
    }
}
