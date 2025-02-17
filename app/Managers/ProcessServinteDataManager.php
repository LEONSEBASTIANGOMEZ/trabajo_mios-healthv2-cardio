<?php

namespace App\Managers;

use App\Enums\ScheduleStates;
use App\Mail\AppointmentConfirmation;
use App\Models\DoctorProcedure;
use App\Models\History;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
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
        if (count($errors = ValidatorManager::scheduleRegistry($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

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

        $doctorSchedules = DoctorSchedulesManager::setDoctorSchedules($doctorSchedules)
        ->byProcedures($doctorProcedure)
        ->byAgreementType($request->agreement_type)
        ->byTypeMode($request->mode_id)
        ->getDoctorSchedule();

        $scheduleDates = DoctorSchedulesManager::searchOccupiedAgendas(
            $doctorSchedules,
            $request->programming_type_id,
            [$request->procedure_id[0]]
        )->getAvailableAgendas()
        ->map(function ($schedule) {
            return array_column($schedule, "schedule_date_time");
        })->collapse();

        $countFounds = 0;
        $startTime = $scheduleGeneratorManager->getStartTime();
        $scheduleDates = $scheduleDates->filter(function ($scheduleDate) use ($startTime, $request, &$countFounds) {
            if ($countFounds < $request->number_days) {
                if (strpos($scheduleDate, $startTime) !== false){
                    $countFounds++;
                    return true;
                }
            }
            return false;
        });

        $input = $request->all();
        $input["procedure_id"] = [$request->procedure_id[0]];
        $data = [];
        $statusCode = 0;
        $scheduleDates->values()->prepend($request->start_date)
        ->each(function ($startDate, $index) use ($input, &$data, &$statusCode) {
            $input["start_date"] = $startDate;
            $input["fechacita"] = explode(" ", $startDate)[0];
            $response = self::setAndSendToServinte($input, $input["duracioncita"]);

            if (!$response->appointmentDocument) {
                throw new Exception("Error en el servidor de proveedor. \n". json_encode($input) , Response::HTTP_FAILED_DEPENDENCY);
            }

            $registerResponse = TemporalScheduleManager::agendaRegistration($input, $response->appointmentDocument);

            if (isset($registerResponse["data"])) {
                if (!$index) {
                    $data = $registerResponse["data"];
                } else {
                    $data["appointments"] = $data["appointments"]
                    ->push($registerResponse["data"]["appointments"]->toArray()[0]);
                    $statusCode = $registerResponse["status_code"];
                }
            } else {
                dd($registerResponse);
            }
        });

        if($statusCode == Response::HTTP_CREATED) {
            self::setAndSendEmail($request->correoelectronico, $data);
        }

        return [
            "message" => 'La agenda se registro correctamente.',
            "status_code" => Response::HTTP_CREATED
        ];
    }

    public static function extraStage(Request $request)
    {
        if (count($errors = ValidatorManager::scheduleRegistry($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        if (count($errors = ValidatorManager::extraSchedule($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $input = $request->all();
        $startDate = self::formatDate($input["start_date"]);
        $input["start_date"] = "$startDate {$input["start_time"]}";

        $response = self::setAndSendToServinte($input, $request->duracioncita);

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

    public function cancelStage(Request $request)
    {
        if (count($errors = ValidatorManager::cancelSchedule($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $stateCancel = TemporalScheduleManager::statusRequired('Cancelada');
        Schedule::where("appointment_code", $request->appointment_code)
        ->get()->each(function ($schedule) use ($stateCancel, $request) {
            TemporalSchedule::where('schedule_id', $schedule->id)
            ->where('state','<>',ScheduleStates::CANCEL_STATE)
            ->update([
                'state' => ScheduleStates::NO_SCHEDULING_STATE,
                'client_id' => null,
                'schedule_id' => null
            ]);

            $History = History::create([
                'client_id'          => $schedule->client_id,
                'procedure_id'       => $schedule->procedure_id,
                'doctor_id'          => $schedule->doctor_id,
                'data'               => $schedule,
                'tipification_id'    => $request->tipification_id ?? 1,
                'user_id'            => auth()->user()->rrhh_id ?? 1,
                'state_id'           => $stateCancel['id'],
                'observation'        => $request->observation,
            ]);

            $schedule->update(['state' => $stateCancel['id']]);
        });

        return [
            "message" => 'La agenda se cancelo correctamente.',
            "status_code" => Response::HTTP_OK
        ];
    }

    private static function setAndSendToServinte(array $request, string $totalDuration)
    {
        $data = [
            "sede" => $request["sede"],
            "sexo" => $request["sexo"],
            "tipo" => $request["tipo"],
            "barrio" => $request["barrio"],
            "idcita" => $request["idcita"] ?? null,
            "celular" => $request["celular"],
            "empresa" => $request["empresa"],
            "nombre1" => $request["nombre1"],
            "nombre2" => $request["nombre2"] ?? null,
            "urgente" => $request["urgente"] ?? null,
            "horacita" => $request["horacita"],
            "telefono" => $request["telefono"],
            "tipocita" => $request["tipocita"],
            "apellido1" => $request["apellido1"],
            "apellido2" => $request["apellido2"] ?? null,
            "direccion" => $request["direccion"],
            "fechacita" => $request["fechacita"],
            "localidad" => $request["localidad"],
            "municipio" => $request["municipio"],
            "ocupacion" => $request["ocupacion"],
            "sedenueva" => $request["sedenueva"] ?? null,
            "valorcita" => (string) $request['valorcita'] ?? null,
            "tipousuario" => $request["tipousuario"],
            "codigomedico" => $request["codigomedico"],
            "codigopostal" => $request["codigopostal"] ?? null,
            "duracioncita" => $totalDuration,
            "nacionalidad" => $request["nacionalidad"],
            "noprogramada" => $request["noprogramada"] ?? null, // TODO para las citas extras
            "codigorecurso" => $request["codigorecurso"] ?? null,
            "indicadorcita" => $request["indicadorcita"][0],
            "observaciones" => $request["observaciones"],
            "identificacion" => $request["identificacion"],
            "paisresidencia" => $request["paisresidencia"],
            "zonaresidencia" => $request["zonaresidencia"],
            "citaasignadapor" => $request["citaasignadapor"],
            "fechanacimiento" => $request["fechanacimiento"],
            "tiporesponsable" => $request["tiporesponsable"],
            "usuarioregistro" => $request["usuarioregistro"] ?? null,
            "citasolorecursos" => $request["citasolorecursos"] ?? null,
            "tipoprogramacion" => $request["tipoprogramacion"],
            "consultoriomedico" => $request["consultoriomedico"],
            "correoelectronico" => $request["correoelectronico"],
            "nombreresponsable" => $request["nombreresponsable"] ?? null,
            "celularresponsable" => $request["celularresponsable"] ?? null,
            "codigoespecialidad" => $request["codigoespecialidad"],
            "fechasolicitudcita" => self::formatDate($request["fechasolicitudcita"]),
            "nivelsocioeconomico" => $request["nivelsocioeconomico"],
            "paisexpidedocumento" => $request["paisexpidedocumento"] ?? null,
            "telefonoresponsable" => $request["telefonoresponsable"] ?? null,
            "telefonosolicitante" => $request["telefonosolicitante"] ?? null,
            "observacionesrecurso" => $request["observacionesrecurso"] ?? null,
            "pacientesolicitacita" => $request["pacientesolicitacita"],
            "citageneralespecifica" => $request["citageneralespecifica"],
            "fechaofrecimientocita" => self::formatDate($request["fechaofrecimientocita"]),
            "parentescoresponsable" => $request["parentescoresponsable"] ?? null,
            "parentescosolicitante" => $request["parentescosolicitante"] ?? null,
            "codigoproductoservicio" => $request["codigoproductoservicio"][0],
            "codigoubicacionrecurso" => $request["codigoubicacionrecurso"] ?? null,
            "entidadexpidedocumento" => $request["entidadexpidedocumento"] ?? null,
            "fechasolicitaasignarcita" => self::formatDate($request["fechasolicitaasignarcita"]),
            "identificacionresponsable" => $request["identificacionresponsable"] ?? null,
            "primerapellidoresponsable" => $request["primerapellidoresponsable"] ?? null,
            "segundoapellidoresponsable" => $request["segundoapellidoresponsable"] ?? null,
            "conceptofacturacionservicio" => $request["conceptofacturacionservicio"][0],
            "nombresapellidossolicitante" => $request["nombresapellidossolicitante"] ?? null,
            "tipoidentificacionresponsable" =>$request["tipoidentificacionresponsable"] ?? null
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
            $data['appointments']->toArray(),
            $data['mode']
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
