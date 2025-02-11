<?php

namespace App\Managers;

use App\Mail\AppointmentConfirmation;
use App\Models\DoctorProcedure;
use App\Services\NotificationService;
use App\Services\ServinteService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ProcessServinteDataManager
{
    public static function normalStage(Request $request)
    {
        $response = self::setAndSendToServinte($request->all(), $request->duracioncita);

        if (!$response->appointmentDocument) {
            throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
        }

        $registerResponse = TemporalScheduleManager::agendaRegistration($request->all(), $response->appointmentDocument);

        if($registerResponse["status_code"] == Response::HTTP_CREATED) {
            self::setAndSendEmail($request->correoelectronico, $registerResponse["data"]);
            unset($registerResponse["data"]);
        }

        return $registerResponse;
    }

    public static function segmentStage(Request $request)
    {
        date_default_timezone_set("America/Bogota");

        if (count($errors = ValidatorManager::scheduleRegistry($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        if (count($errors = ValidatorManager::schedulesSegmented($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $doctorProcedure = DoctorProcedure::doctorId([$request->doctor_id])
        ->specialityId([$request->specialty_id])->procedureId($request->procedure_id[0])
        ->limit(1)->get();

        $scheduleGeneratorManager = new SchedulingGeneratorManager($request->all());

        $doctorSchedules = $scheduleGeneratorManager->searchProceduresForSegmented();
        if (!$doctorSchedules->count()) {
            throw new Exception("No se encontraron horarios disponibles para agendar.", Response::HTTP_NOT_FOUND);
        }

        $requiredDateTimeList = $scheduleGeneratorManager->getRequiredDateTimeList();

        $doctorSchedules = DoctorSchedulesManager::setDoctorSchedules($doctorSchedules)
        ->byProcedures($doctorProcedure)
        ->byAgreementType($request->agreement_type)
        ->byTypeMode($request->mode_id)
        ->getDoctorSchedule();

        DoctorSchedulesManager::searchOccupiedAgendas(
            $doctorSchedules,
            $request->programming_type_id,
            [$request->procedure_id[0]]
        )->getAvailableAgendas()
        ->each(function ($schedules) use ($requiredDateTimeList) {
            $found = false;
            foreach ($schedules as $schedule) {
                if (in_array($schedule["schedule_date_time"], $requiredDateTimeList)) {
                    $found = true;
                    break;
                }
            }
            if (!$found) throw new Exception("No se encontraron horarios disponibles para agendar", Response::HTTP_NOT_FOUND);
        });

        array_unshift($requiredDateTimeList, $request->start_date);

        $input = $request->all();
        $input["procedure_id"] = $request->procedure_id[0];
        $data = [];
        $statusCode = 0;
        collect($requiredDateTimeList)
        ->each(function ($startDate, $index) use ($input, &$data, &$statusCode) {
            $input["start_date"] = $startDate;
            $response = self::setAndSendToServinte($input, $input["duracioncita"]);

            if (!$response->appointmentDocument) {
                throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
            }

            $registerResponse = TemporalScheduleManager::agendaRegistration($input, $response->appointmentDocument);
            if (!$index) {
                $data = $registerResponse["data"];
            } else {
                $data["appointments"] = $data["appointments"] + $registerResponse["data"]["appointments"];
                $statusCode = $registerResponse["status_code"];
            }
        });

        if($statusCode == Response::HTTP_CREATED) {
            self::setAndSendEmail($request->correoelectronico, $data);
            unset($registerResponse["data"]);
        }

        return [
            "message" => 'La agenda se registro correctamente.',
            "status_code" => Response::HTTP_CREATED
        ];
    }

    private static function setAndSendToServinte(array $request, string $totalDuration)
    {
        $data = [
            "sede" => $request["sede"],
            "sexo" => $request["sexo"],
            "tipo" => $request["tipo"],
            "barrio" => $request["barrio"],
            "idcita" => $request["idcita"],
            "celular" => $request["celular"],
            "empresa" => $request["empresa"],
            "nombre1" => $request["nombre1"],
            "nombre2" => $request["nombre2"],
            "urgente" => $request["urgente"],
            "horacita" => $request["horacita"],
            "telefono" => $request["telefono"],
            "tipocita" => $request["tipocita"],
            "apellido1" => $request["apellido1"],
            "apellido2" => $request["apellido2"],
            "direccion" => $request["direccion"],
            "fechacita" => $request["fechacita"],
            "localidad" => $request["localidad"],
            "municipio" => $request["municipio"],
            "ocupacion" => $request["ocupacion"],
            "sedenueva" => $request["sedenueva"],
            "valorcita" => "{$request['valorcita']}",
            "tipousuario" => $request["tipousuario"],
            "codigomedico" => $request["codigomedico"],
            "codigopostal" => $request["codigopostal"],
            "duracioncita" => $totalDuration,
            "nacionalidad" => $request["nacionalidad"],
            "noprogramada" => $request["noprogramada"],
            "codigorecurso" => $request["codigorecurso"],
            "indicadorcita" => $request["indicadorcita"][0],
            "observaciones" => $request["observaciones"],
            "identificacion" => $request["identificacion"],
            "paisresidencia" => $request["paisresidencia"],
            "zonaresidencia" => $request["zonaresidencia"],
            "citaasignadapor" => $request["citaasignadapor"],
            "fechanacimiento" => $request["fechanacimiento"],
            "tiporesponsable" => $request["tiporesponsable"],
            "usuarioregistro" => $request["usuarioregistro"],
            "citasolorecursos" => $request["citasolorecursos"],
            "tipoprogramacion" => $request["tipoprogramacion"],
            "consultoriomedico" => $request["consultoriomedico"],
            "correoelectronico" => $request["correoelectronico"],
            "nombreresponsable" => $request["nombreresponsable"],
            "celularresponsable" => $request["celularresponsable"],
            "codigoespecialidad" => $request["codigoespecialidad"],
            "fechasolicitudcita" => self::formatDate($request["fechasolicitudcita"]),
            "nivelsocioeconomico" => $request["nivelsocioeconomico"],
            "paisexpidedocumento" => $request["paisexpidedocumento"],
            "telefonoresponsable" => $request["telefonoresponsable"],
            "telefonosolicitante" => $request["telefonosolicitante"],
            "observacionesrecurso" => $request["observacionesrecurso"],
            "pacientesolicitacita" => $request["pacientesolicitacita"],
            "citageneralespecifica" => $request["citageneralespecifica"],
            "fechaofrecimientocita" => self::formatDate($request["fechaofrecimientocita"]),
            "parentescoresponsable" => $request["parentescoresponsable"],
            "parentescosolicitante" => $request["parentescosolicitante"],
            "codigoproductoservicio" => $request["codigoproductoservicio"][0],
            "codigoubicacionrecurso" => $request["codigoubicacionrecurso"],
            "entidadexpidedocumento" => $request["entidadexpidedocumento"],
            "fechasolicitaasignarcita" => self::formatDate($request["fechasolicitaasignarcita"]),
            "identificacionresponsable" => $request["identificacionresponsable"],
            "primerapellidoresponsable" => $request["primerapellidoresponsable"],
            "segundoapellidoresponsable" => $request["segundoapellidoresponsable"],
            "conceptofacturacionservicio" => $request["conceptofacturacionservicio"][0],
            "nombresapellidossolicitante" => $request["nombresapellidossolicitante"],
            "tipoidentificacionresponsable" =>$request["tipoidentificacionresponsable"]
        ];

        return (new ServinteService)->createAppointment($data);
    }

    private static function setAndSendEmail(string $email, array $data)
    {
        $to = [$email];
        $cc = [];
        $cco = [];
        $subject = 'Confirmación de cita';
        $body = (new AppointmentConfirmation(
            $data['client'],
            $data['consultingRoom'],
            $data['appointments'],
            $data['procedureId']
        ))->render();
        $document = [];
        // if ($data['path_preparation'] != null) {
        //     foreach ($data['path_preparation'] as $key => $path) {
        //         $exists = Storage::exists($path);
        //         if (!$exists) {
        //             continue;
        //         }
        //         $document[] = ['file' => Storage::get($path), 'name' => $data['path_file_name'][$key]];
        //     }
        // }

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
