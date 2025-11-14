<?php

namespace App\Managers;

use App\Enums\ScheduleStates;
use App\Mail\AppointmentCancellation;
use App\Mail\AppointmentConfirmation;
use App\Mail\AppointmentUpdated;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\DoctorProcedure;
use App\Models\History;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use App\Models\ConfirmationSchedule;
use App\Models\ProcedureSpecialityService;
use App\Services\NotificationService;
use App\Services\GraphService;
use App\Services\ServinteService;
use App\Utils\DateTimeMap;
use App\Utils\Helpers;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\ConsultAppointmentController;
use App\Models\PendingCancellation;
use Tymon\JWTAuth\Facades\JWTAuth;


class ProcessServinteDataManager
{
    /**
     * Escenario para las reservas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Http\Request $request
     * @throws \Exception
     * @return array
     */
    public static function reserveStage(Request $request)
    {
        $response = null;
        
        if(isset($request->type_reserve) && $request->type_reserve == "UNRESERVE_LAST" ){
            if ($request->reserved_schedules != "") {
                self::unreserve($request);
            }
            
            $response =  [
                "reserved_schedules" => [],
                "status_code" => Response::HTTP_CREATED
            ];

        }else{

            $schedulingGeneratorManager = new SchedulingGeneratorManager($request->all());
           
            if (!$schedulingGeneratorManager->validateReservation()){
                return [
                    "message" => 'La agenda fue ocupada en el tiempo de selección.',
                    "status_code" => 400
                ];
            }
    
            switch ($request->stage) {
                case 'NORMAL':
                    $response = self::normalReserve($request);
                    break;
                case 'SEGMENT':
                    $response = self::segmentReserve($request);
                    break;
                case 'REPROGRAMMING':
                    $response = self::reprogrammingReserve($request);
                    break;
                default:
                    throw new Exception("No existe el caso de reserva seleccionado.", Response::HTTP_NOT_FOUND);
            }
        }
      
        return $response;
    }

    /**
     * Agenda los escenarios normales y de exámenes multiples
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Http\Request|array $request
     * @throws \Exception
     * @return array
     */
    public static function normalStage($request)
    {
        $input = is_array($request) ? $request : $request->all();
        if (count($errors = ValidatorManager::scheduleRegistry($input))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }
       
        $start_date = isset($request->start_date) ? $request->start_date : $request['start_date'];
        $date_schedule = Carbon::parse($start_date)->setTimezone('America/Bogota')->format('Y-m-d');
         $payload = array(
            'codigoMedico' => (isset($request->codigomedico) ? $request->codigomedico : $request['codigomedico']),
            'fechaInicial' => $date_schedule,
            'fechaFinal' =>  $date_schedule,
            'codigoEspecialidad' => (isset($request->codigoespecialidad) ? $request->codigoespecialidad : $request['codigoespecialidad'])
          );

        $sync_schedule = (new PendingSchedulesManager)->syncDoctorSchedules($payload); 
       
        $response = self::setAndSendToServinte($input, $request['duracioncita']);
        if (!$response->appointmentDocument) {
            throw new Exception("Error en el servidor de proveedor.", Response::HTTP_FAILED_DEPENDENCY);
        }
        
        $appointmentDocument = $response->appointmentDocument;
        $data = [];
        $errors = [];
        $statusCode = 0;
        $counter = 0;
        collect($input['reserved_schedules'])
            ->each(function ($startDate, $index) use ($input, &$data, &$statusCode, &$errors, &$counter, $appointmentDocument) {
                $input["start_date"] = $startDate;
                $input["fechacita"] = explode(" ", $startDate)[0];
                $input['temporalSchedule'] = TemporalSchedule::find($index);
                $input["procedure_id"] = $input['temporalSchedule']->procedure->id;
                $registerResponse = TemporalScheduleManager::agendaRegistration($input, $appointmentDocument);
                if (isset($registerResponse["data"])) {
                    if (!$counter) {
                        $data = $registerResponse["data"];
                        $data["appointments"] = [$registerResponse["data"]["appointments"]];
                    } else {
                        $data["appointments"][] = $registerResponse["data"]["appointments"];
                    }
                    $statusCode = $registerResponse["status_code"];
                } else {
                    $errors[] = $registerResponse;
                }
                $counter++;
            });


        if (count($errors)) {
            return [
                "message" => 'El agendamiento tuvo errores.',
                "errors" => $errors,
                "status_code" => Response::HTTP_PARTIAL_CONTENT
            ];
        }

        $servinteService = new ServinteService();
        $cita = $servinteService->history(["idcita" => $response->appointmentDocument]);
        $data["ubicacion"] = $cita->appointmentHistory[0]["ubicacion"];

        $procedureId = $input['procedure_id'];
        $specialtyId = $input['specialty_id']; 

        $procedureSpeciality = ProcedureSpecialityService::where('procedure_id', $procedureId)
            ->where('speciality_service_id', $specialtyId)
            ->first();

        $data['recommendations'] = $procedureSpeciality ? $procedureSpeciality->preparation_comments : null;

        if ($statusCode == Response::HTTP_CREATED) {
            self::setAndSendEmail($input['correoelectronico'], $data);
        }
        return [
            "message" => "La agenda se registró correctamente.<br>" .
                "ID cita:   $response->appointmentDocument<br>" .
                "Ubicación: $response->appointmenCodeDoctorOffice<br>" .
                "Doctor:    $response->appointmentDoctor<br>" .
                "Fecha:     $response->appointmentDate<br>" .
                "Hora:      $response->appointmentTime",
            "status_code" => Response::HTTP_CREATED,
            "new_appointment_id" => $response->appointmentDocument

        ];
    }

    /**
     * Reserva la agenda para los escenarios normales y los de exámenes multiples
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Http\Request $request
     * @throws \Exception
     * @return array
     */
    public static function normalReserve(Request $request)
    {
        if (count($errors = ValidatorManager::reserve($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $reservedSchedules = [];
        foreach ($request->procedure_id as $procedureId) {
            $created = TemporalSchedule::saveOrUpdateSchedule(
                $request->doctor_id,
                $request->start_date,
                TemporalSchedule::calculateEndDate($request->start_date, $request->programming_type_id),
                ["id" => ScheduleStates::SCHEDULED_STATE],
                $procedureId,
                $request->specialty_id,
                1,
                $request->consulting_room_id,
                $request->client_id,
                1,
                $request->noprogramada ?? false,
                null
            );
            $reservedSchedules[$created->id] = $request->start_date;
        }

        if ($request->reserved_schedules) {
            self::unreserve($request);
        }

        return [
            "reserved_schedules" => $reservedSchedules,
            "status_code" => Response::HTTP_CREATED
        ];
    }

    /**
     * Reserva para el escenario de los segmentados (en serie)
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Http\Request $request
     * @throws \Exception
     * @return array
     */
    public static function segmentReserve(Request $request)
    {
        date_default_timezone_set("America/Bogota");

        if (count($errors = ValidatorManager::segmentedReserve($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        if (count($errors = ValidatorManager::reserve($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $doctorProcedure = DoctorProcedure::doctorId([$request->doctor_id])
            ->specialityId([$request->specialty_id])->procedureId($request->procedure_id[0])
            ->limit(1)->get();

        $dateTimeMap = (new DateTimeMap($request->start_date, $request->number_days, $request->time_frequency, $request->weekdays))
            ->generateMap();

        $scheduleGeneratorManager = new SchedulingGeneratorManager($request->all(), $dateTimeMap->getList());

        $doctorSchedules = $scheduleGeneratorManager->searchProceduresForSegmented();
        if (!$doctorSchedules->count()) {
            throw new Exception("No se encontraron horarios disponibles para agendar.", Response::HTTP_NOT_FOUND);
        }

        $doctorSchedules = DoctorSchedulesManager::setDoctorSchedules($doctorSchedules)
            ->byProcedures($doctorProcedure)
            ->byAgreementType($request->agreement_type)
            ->byTypeMode($request->mode_id)
            ->getDoctorSchedule();
        
        if (!$doctorSchedules->count()) {
            throw new Exception("No se encontraron horarios disponibles para el examen.", Response::HTTP_NOT_FOUND);
        }

        $scheduleDates = DoctorSchedulesManager::searchOccupiedAgendas(
            $doctorSchedules,
            $request->programming_type_id,
            [$request->procedure_id[0]]
        )->getAvailableAgendas()
            ->map(function ($schedule) {
                return array_column($schedule, "schedule_date_time");
            })->collapse()->map(function ($schedule) {
                $schedule = explode(":", $schedule);
                array_pop($schedule);
                return implode(":", $schedule);
            });

        $schedulesSelected = [];
        foreach ($dateTimeMap->getMap() as $dateTimeBase => $alternativeDateTimes) {
            if ($scheduleDates->search($dateTimeBase) !== false) {
                $schedulesSelected[] = $dateTimeBase;
                continue;
            }
            $found = false;
            foreach ($alternativeDateTimes as $dateTime) {
                if ($scheduleDates->search($dateTime) !== false) {
                    $schedulesSelected[] = $dateTime;
                    $found = true;
                    break;
                }
            }
            if (!$found) throw new Exception("No se encontraron horarios disponibles para agendar.", Response::HTTP_NOT_FOUND);
        }

        $reservedSchedules = [];
        foreach ($schedulesSelected as $scheduleSelected) {
            foreach ($request->procedure_id as $procedureId) {
                $created = TemporalSchedule::saveOrUpdateSchedule(
                    $request->doctor_id,
                    $scheduleSelected,
                    TemporalSchedule::calculateEndDate($scheduleSelected, $request->programming_type_id),
                    ["id" => ScheduleStates::SCHEDULED_STATE],
                    $procedureId,
                    $request->specialty_id,
                    1,
                    $request->consulting_room_id,
                    $request->client_id,
                    1,
                    $request->noprogramada ?? false,
                    null
                );
                $reservedSchedules[$created->id] = $scheduleSelected;
            }
        }

        if ($request->reserved_schedules) {
            self::unreserve($request);
        }

        return [
            "reserved_schedules" => $reservedSchedules,
            "schedules_selected" => $schedulesSelected,
            "status_code" => Response::HTTP_CREATED
        ];
    }

    /**
     * Modifica el estado de las reservas a disponible
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Http\Request $request
     * @return array{message: string, status_code: int}
     */
    public static function unreserve(Request $request)
    {
        if (count($errors = ValidatorManager::unreserve($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        foreach ($request->reserved_schedules as $key => $reservedSchedule) {
            $reservedSchedule = TemporalSchedule::find($key);
            $reservedSchedule->state = ScheduleStates::NO_SCHEDULING_STATE;
            $reservedSchedule->save();
        }

        return [
            "message" => "Las reservas quedaron disponibles",
            "status_code" => Response::HTTP_OK
        ];
    }

    public static function reprogrammingReserve(Request $request)
    {
        $schedules = Schedule::where('appointment_code', $request->appointment_code)
            ->pluck('id')->toArray();

        $temporalSchedules = TemporalSchedule::whereIn('schedule_id', $schedules)
            ->get();

        $collection = $temporalSchedules->count() ? $temporalSchedules : collect($request->procedure_id);


        $reservedSchedules = [];
        $collection->each(function ($item) use ($request, &$reservedSchedules) {
            $created = TemporalSchedule::create([
                "doctor_id" => $request->doctor_id,
                "start" => $request->start_date,
                "end" => TemporalSchedule::calculateEndDate($request->start_date, $request->programming_type_id),
                "state" => ScheduleStates::SCHEDULED_STATE,
                "procedure_id" => $item->procedure_id ?? $item,
                "speciality_id" => $item->speciality_id ?? $request->specialty_id,
                "consulting_room_id" => $item->consulting_room_id ?? $request->consulting_room_id,
                "client_id" => $item->client_id ?? $request->client_id,
                "rrhh_id" => 1,
                "campaign_id" => 1,
                "is_extra_schedule" => $item->is_extra_schedule ?? $request->is_extra_schedule ?? 0
            ]);
            $reservedSchedules[$created->id] = $request->start_date;
        });
        

        if ( $request->reserved_schedules != "" && (is_arrray($request->reserved_schedules) && count($request->reserved_schedules) > 0 ) ) {
            self::unreserve($request);
        }

        return [
            "reserved_schedules" => $reservedSchedules,
            "status_code" => Response::HTTP_CREATED
        ];
    }

    /**
     * Registra una agenda en serie
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Request $request
     * @return array
     */
    public static function segmentScheduleStage(Request $request)
    {
        $input = $request->all();
        $data = [];
        $errors = [];
        $statusCode = 0;
        $counter = 0;
        $appointmentDocumentId = "";

        $schedule_dates = self::generateSegmentedDates($input['start_date']);

        if (isset($schedule_dates['start_date']) && isset($schedule_dates['end_date'])) {
            $payload = array(
                'codigoMedico' => $input['codigomedico'],
                'fechaInicial' => $schedule_dates['start_date'],
                'fechaFinal' =>  $schedule_dates['end_date'],
                'codigoEspecialidad' => $input['codigoespecialidad']
            );

            $sync_schedule = (new PendingSchedulesManager)->syncDoctorSchedules($payload);
        }

        collect($request->reserved_schedules)
            ->each(function ($startDate, $index) use ($input, &$data, &$statusCode, &$errors, &$counter, &$appointmentDocumentId) {
                $input["start_date"] = $startDate;
                $input["fechacita"] = explode(" ", $startDate)[0];
                $input['temporalSchedule'] = TemporalSchedule::find($index);
                $response = self::setAndSendToServinte($input, $input["duracioncita"]);

                if (!$response->appointmentDocument) {
                    throw new Exception("Error en el servidor de proveedor.",
                        Response::HTTP_FAILED_DEPENDENCY
                    );
                }
                $appointmentDocumentId = $response->appointmentDocument;
                $registerResponse = TemporalScheduleManager::agendaRegistration($input, $response->appointmentDocument);

                if (isset($registerResponse["data"])) {
                    if (!$counter) {
                        $data = $registerResponse["data"];
                        $data["appointments"] = [$registerResponse["data"]["appointments"]];
                    } else {
                        $data["appointments"][] = $registerResponse["data"]["appointments"];
                        $statusCode = $registerResponse["status_code"];
                    }
                } else {
                    $errors[] = $registerResponse;
                }
                $counter++;
            });

        if (count($errors)) {
            return [
                "message" => 'El agendamiento tuvo errores.',
                "errors" => $errors,
                "status_code" => Response::HTTP_PARTIAL_CONTENT
            ];
        }

        if ($statusCode == Response::HTTP_CREATED) {
            $servinteService = new ServinteService();
            $cita = $servinteService->history(["idcita" => $appointmentDocumentId]);
            $data["ubicacion"] = $cita->appointmentHistory[0]["ubicacion"];
            self::setAndSendEmail($request->correoelectronico, $data);
        }

        return [
            "message" => 'La agenda se registro correctamente.',
            "status_code" => Response::HTTP_CREATED
        ];
    }

    /**
     * Registra una agenda extra
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Request $request
     * @return array
     */
    public static function extraStage(Request $request)
    {
        if (count($errors = ValidatorManager::scheduleRegistry($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        if (count($errors = ValidatorManager::extraSchedule($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }

        $input = $request->all();
        $startDate = self::formatDate($input["startDate"]);
        $input["start_date"] = "$startDate {$input["startTime"]}";
        $input["fechacita"] = self::formatDate($input["fechacita"]);

        $response = self::setAndSendToServinte($input, $request->duracioncita);

        if (!$response->appointmentDocument) {
            throw new Exception(json_encode([
                "message" => "Error en el servidor de proveedor.",
                "error" => $response
            ]), Response::HTTP_FAILED_DEPENDENCY);
        }

        $dateTime = Carbon::parse($input["start_date"]);
        $mode = Resource::find($request["mode_id"]);
        $consultingRoom = ConsultingRoom::find($request["consulting_room_id"]);
        $doctor = Doctor::find($request["doctor_id"]);
        $procedures = Procedure::whereIn("id", $request->procedure_id)->get();

        $data = [
            'client' => "{$request['first_name']} {$request['last_name']}",
            'consultingRoom' => $consultingRoom->name,
            'appointments' => [],
            'mode' => $mode->code
            // 'path_preparation' => $Procedures2->pluck("path_preparation")->toArray(),
            // 'path_file_name' => $Procedures2->pluck("path_file_name")->toArray(),
        ];

        foreach ($procedures as $procedure) {
            $specialty = $procedure->procedure_speciality_services()
                ->where("speciality_services.id", $request["specialty_id"])
                ->first();
            $campaign_id = $specialty->campaign_id;
            $end_date = TemporalSchedule::calculateEndDate($input["start_date"], $request["programming_type_id"]);

            $Schedule = new Schedule();
            $Schedule->doctor_id = $request["doctor_id"];
            $Schedule->appointment_code = $response->appointmentDocument;
            $Schedule->start = $input["start_date"];
            $Schedule->end = $end_date;
            $Schedule->state = ScheduleStates::CONFIRMED_STATE;
            $Schedule->campaign_id = $campaign_id;
            $Schedule->client_id = $request["client_id"];
            $Schedule->procedure_id = $procedure->id;
            $Schedule->speciality_id = $request["specialty_id"];
            $Schedule->consulting_room_id = $request["consulting_room_id"];
            $Schedule->entity = $request["entity"] ?? "";
            $Schedule->date_client = null;
            $Schedule->first_date = null;
            $Schedule->mode_id = $request["mode_id"] ?? null;
            $Schedule->meeting_type_id = $request["meeting_type_id"] ?? null;
            $Schedule->procedure_type_id = $procedure->procedure_type ?? null;
            $Schedule->programming_type_id = $request["programming_type_id"] ?? null;
            $Schedule->meeting_sub_type_id = $request["meeting_sub_type_id"] ?? null;
            $Schedule->observations = $request["observations"] ?? null;
            $Schedule->other_information = $request["other_information"] ?? null;
            $Schedule->rrhh_id = 1;
            $Schedule->fechasolicitaasignarcita = $request['fechasolicitaasignarcita'];
            $Schedule->fechaofrecimientocita = $request['fechaofrecimientocita'];
            $Schedule->fechasolicitudcita = $request['fechasolicitudcita'];
            $Schedule->is_extra_schedule = $request['noprogramada'] ?? false;
            $Schedule->save();

            $data['appointments'][] = [
                "appointmentCode" => $response->appointmentDocument,
                "date" => $dateTime->format('Y-m-d'),
                "hour" => $dateTime->format('H:i'),
                "specialty" => $specialty->name,
                "procedure" => $procedure->name,
                "doctor" => $doctor->full_name,
            ];
        }

        self::setAndSendEmail($request->correoelectronico, $data);

        return [
            "message" => 'La agenda se registro correctamente.',
            "status_code" => Response::HTTP_CREATED,
        ];
    }

    /**
     * Cancelación de una agenda
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Request $request
     * @return array
     */
    public static function cancelStage(Request $request)
    {
        $input = is_array($request) ? $request : $request->all();
        if (count($errors = ValidatorManager::cancelSchedule($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }
     
        $idcita = isset($request->idcita) ? $request->idcita : $request['idcita'];
        $schedules = Schedule::where("appointment_code", $idcita)
            ->where('state', ScheduleStates::CANCEL_STATE)
            ->get();

        $servinteService = new ServinteService();
        $response = $servinteService->history($request->only(["idcita"]));
        if ($schedules->count() || trim($response->appointmentHistory[0]['estadocita']) == 'CANCELADA') {
            return [
                "message" => 'No es posible cancelar esta cita, ya se encuentra en estado cancelado.',
                "status_code" => Response::HTTP_BAD_REQUEST
            ];
        }

        self::handleCancellationLock($input);

        $schedules = Schedule::where("appointment_code", $idcita)
            ->get()->each(function ($schedule) use ($request) {
                if (! $schedule->is_extra_schedule) {
                    $temporalSchedule = TemporalSchedule::where('schedule_id', $schedule->id)
                    ->where('state', '<>', ScheduleStates::CANCEL_STATE)->first();
                    $temporalSchedule->state = ScheduleStates::NO_SCHEDULING_STATE;
                    $temporalSchedule->client_id = null;
                    $temporalSchedule->schedule_id = null;
                    $temporalSchedule->save();
                }

                $History = History::create([
                    'procedure_id'       => $schedule->procedure_id,
                    'doctor_id'          => $schedule->doctor_id,
                    'data'               => $schedule,
                    'tipification_id'    => 26,
                    'user_id'            => auth()->user()->rrhh_id ?? 1,
                    'state_id'           => ScheduleStates::CANCEL_STATE,
                    'observation'        => $request->observation ?? "Esta cita ha cido cancelada",
                ]);

                $schedule->state = ScheduleStates::CANCEL_STATE;
                $schedule->save();
            });

        if ($schedules->count()) {
            $appointments = $schedules->map(function ($schedule) {
                $dateTime = Carbon::parse($schedule->start);
                return [
                    "appointmentCode" => $schedule->appointment_code,
                    "date" => $dateTime->format('Y-m-d'),
                    "hour" => $dateTime->format('H:i'),
                    "specialty" => $schedule->speciality_service->name,
                    "procedure" => $schedule->procedure->name,
                    "doctor" => $schedule->doctor->full_name,
                ];
            });
            $schedule = $schedules->first();
            $first_name = isset($request->first_name) ? $request->first_name : $request['first_name'];
            $last_name = isset($request->last_name) ? $request->last_name : $request['last_name'];

            $dataToSend = [
                'client' => "$first_name $last_name",
                'consultingRoom' => $schedule->consulting_room->name,
                'appointments' => $appointments,
                'mode' => $schedule->mode->code,
                'ubicacion' => $response->appointmentHistory[0]["ubicacion"]
            ];
        } else {
            $response = $servinteService->history($request->only(["idcita"]));
            $email = $response->correoelectronico;
            $appointments = [];
            $appointmentDocument = isset($request->appointmentDocument) ? $request->appointmentDocument : $request['appointmentDocument'];
            foreach ($response->appointmentHistory as $appointment) {
                if ($appointment['idcita'] == $idcita || $appointment['idcita'] == $appointmentDocument) {
                    $appointments[] = [
                        "appointmentCode" => $appointment['idcita'],
                        "date" => $appointment['fechacita'],
                        "hour" => $appointment['horacita'],
                        "specialty" => $appointment['especialidad'],
                        "procedure" => $appointment['productoservicio'],
                        "doctor" => $appointment['medico'],
                    ];
                }
            }
            $dataToSend = [
                'client' => "$response->nombre1 $response->apellido1",
                'consultingRoom' => "",
                'appointments' => $appointments,
                'mode' => "P",
                'ubicacion' => $response->appointmentHistory[0]["ubicacion"]
            ];
        }
        try{
            $email = isset($request->email) ? $request->email : $request['email'];
            self::setAndSendEmail($email ?? $email, $dataToSend, "CANCELLATION");

        }catch (\Throwable $e) {
            Log::error($e);
        }
        return [
            "message" => 'La agenda se cancelo correctamente.',
            "status_code" => Response::HTTP_OK
        ];
    }

    public static function reprogrammingStage(Request $request)
    {
        Log::info('************$request 1********************');
        Log::info($request);
        Log::info('************');
        $old_schedule = (new ServinteService)->consultAppointment($request->all());
        $scheduleResponse = self::normalStage($request->except('idcita'));

        History::create([
            'procedure_id' => $old_schedule->procedure_id[0],
            'doctor_id' => $old_schedule->doctor_id,
            'data' => json_encode($old_schedule),
            'tipification_id' => 27,
            'user_id' => auth()->user()->rrhh_id ?? 1,
            'state_id' => ScheduleStates::CANCEL_STATE,
            'observation' => "Esta cita ha sido reprogramada",
        ]);

        try {
            self::cancelStage($request);
            Log::info('************ $request 3********************');
            Log::info($request);
            Log::info('************');

        } catch (\Throwable $e) {

            
        }

        return [
            "message" => str_replace(
                "La agenda se registró correctamente.",
                "La agenda se reprogramó correctamente.",
                $scheduleResponse['message']
            ),
            "status_code" => Response::HTTP_OK,
            "new_appointment_id" => $scheduleResponse['new_appointment_id']?? null
        ];
    }

    /**
     * Envía datos para agendar e servinte
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param array $request
     * @param string $totalDuration
     * @return mixed
     */
    private static function setAndSendToServinte(array $request, string $totalDuration)
    {
        $request["totalDuration"] = $totalDuration;
        $request["fechasolicitudcita"] = self::formatDate($request["fechasolicitudcita"]);
        $request["fechaofrecimientocita"] = self::formatDate($request["fechaofrecimientocita"]);
        $request["fechasolicitaasignarcita"] = self::formatDate($request["fechasolicitaasignarcita"]);

        return (new ServinteService)->createAppointment($request);
    }

    /**
     * Verifica si es un correo de cancelación o de confirmación
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $email
     * @param array $data
     * @param string $type
     * @return void
     */
    private static function setAndSendEmail(string $email, array $data, string $type = "CONFIRMATION")
    {
        //Instancia del servicio que contiene el método para enviar emails
        $graphService = new GraphService;
        if ($type == "CANCELLATION") {
            $subject = 'Cancelación de cita';
            $body = (new AppointmentCancellation($data))->render();
        } elseif ($type == "UPDATED") {
            $subject = 'Actualización de datos de cita';
            $body = (new AppointmentUpdated($data))->render();
        } else {
            $subject = 'Confirmación de cita';
            $body = (new AppointmentConfirmation($data))->render();
        }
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
            //Nueva función para envío de correos
            $graphService->sendMail($email, $subject, $body);
        } catch (Exception $e) {
            Log::error('Ocurrio un error al intentar enviar el email: ' . $e);
            throw new Exception(json_encode([
                "message" => "Ocurrió un error al intentar enviar el email",
                "error" => $e->getMessage()
            ]), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Cambia el formato de la fecha
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $date
     * @return string
     */
    public static function formatDate(string $date)
    {
        $date = Carbon::createFromFormat("d/m/Y", $date);
        return $date->format("Y-m-d");
    }

    /**
     * Actualiza una agenda existente
     * @author Yulisa Jiménez Ramos
     * @date 09-04-2025
     * @param Request $request
     * @return array
     */
    public static function updateStage(Request $request)
    {
        if (count($errors = ValidatorManager::updateStage($request))) {
            throw new Exception(json_encode($errors), Response::HTTP_BAD_REQUEST);
        }
        
        $servinteService = new ServinteService;
        $response = $servinteService->actualizarCita($request->all());

        $historyResponse = $servinteService->history($request->only(["idcita"]));
        $data = [
            'client' => "{$request['nombre1']} {$request['nombre2']}{$request['apellido1']} {$request['apellido2']}",
            'appointments' => [
                [
                    "appointmentCode" => $response->appointmentDocument,
                    "date" => Carbon::parse($response->appointmentDate)->format('Y-m-d'),
                    "hour" => Carbon::parse($response->appointmentTime)->format('H:i'),
                    "doctor" => $response->appointmentDoctor,
                    "procedure" => $response->appointmentExamProcedure,
                    "specialty" => $response->appointmentSpecialty,
                ]
            ],
            'mode' => $request->mode_code,
            'ubicacion' => $historyResponse->appointmentHistory[0]["ubicacion"],
            'consultingRoom' => $historyResponse->appointmentHistory[0]["consultorio"],

        ];

        self::setAndSendEmail($request->correoelectronico, $data, "UPDATED");

        return [
            "message" => "La agenda se actualizó correctamente.<br>" .
                "ID cita:   $response->appointmentDocument<br>" .
                "Ubicación: $response->appointmenCodeDoctorOffice<br>" .
                "Doctor:    $response->appointmentDoctor<br>" .
                "Fecha:     $response->appointmentDate<br>" .
                "Hora:      $response->appointmentTime",
            "status_code" => Response::HTTP_OK
        ];
    }

    /**
     *(portal Público) Valida el token de autenticación, confirma o cancela una cita,envía correo de notificación. 
     * @author: Yulisa Jiménez Ramos
     * @date: 25-04-2025
     * @param Request $request 
     * @return array 
     */
    public function confirmationSchedule(Request $request)
    {
        try {
            $tokenString = $request->bearerToken();
            if (!$tokenString) {
                return ["message" => "Token no proporcionado.", "status_code" => Response::HTTP_UNAUTHORIZED];
            }

            try {
                $payload = JWTAuth::setToken($tokenString)->getPayload();
                if (!$payload->hasKey('exp') || $payload->get('exp') < time()) {
                    return ["message" => "Token expirado.", "status_code" => 401];
                }
            } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
                return ["message" => "Token expirado.", "status_code" => 401];
            } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
                return ["message" => "Token inválido.", "status_code" => 401];
            } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
                return ["message" => "Error al procesar el token.", "status_code" => 401];
            }

            $conf_schedule = ConfirmationSchedule::with('schedule')->where('appointment_code', $request->idCita)->first();
            $servinteService = new ServinteService;
            $historyResponse = $servinteService->history(["idcita" => $request->idCita]);

            if (!$conf_schedule || empty($historyResponse->appointmentHistory)) {
                return ["message" => "No se encontró la cita para confirmar o cancelar.", "status_code" => Response::HTTP_NOT_FOUND];
            }

            if ($conf_schedule->indicator_confirmation == 1 || $conf_schedule->indicator_confirmation == 2) {
                $currentStatus = $conf_schedule->indicator_confirmation == 1 ? 'confirmada' : 'cancelada';
                return [
                    "message" => "Esta cita ya ha sido $currentStatus anteriormente.",
                    "status_code" => Response::HTTP_BAD_REQUEST
                ];
            }
            $patientName = trim($historyResponse->nombre1 . ' ' . $historyResponse->nombre2 . ' ' . $historyResponse->apellido1 . ' ' . $historyResponse->apellido2);

            if ($request->confirmation == 2) {
                $payload = [
                    "idcita" => $request->idCita,
                    "email" =>  $conf_schedule->schedule->patientEmail,
                    "appointmentDocument" => $request->idCita,
                    "cancellationReason" => '06',
                    "cancellationPersonName" => $patientName,
                    "cancellationObservation" => $request->observations,
                    "location" => $historyResponse->appointmentHistory[0]['codigosede'],
                    "appointment_type" => $historyResponse->appointmentHistory[0]['codigotipocita'],
                    "userCancel" => $historyResponse->identificacion,
                    "first_name" => $historyResponse->nombre1 . '' . $historyResponse->nombre2,
                    "last_name" =>  $historyResponse->apellido1 . '' . $historyResponse->apellido1
                ];

                $cancelResponse = self::cancelStage(new Request($payload));

                if (isset($cancelResponse->status_code)) {
                    return ["message" => "Error en cancelación Servinte.", "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR];
                }

                $action = "CANCELLED";
            } else {
                $data = [
                    'client' => $patientName,
                    'appointments' => [[
                        "appointmentCode" => $request->idCita,
                        "date" => Carbon::parse($historyResponse->appointmentHistory[0]['fechacita'])->format('Y-m-d') ?? '',
                        "hour" => Carbon::parse($historyResponse->appointmentHistory[0]['horacita'])->format('H:i') ?? '',
                        "doctor" => $historyResponse->appointmentHistory[0]['medico'] ?? '',
                        "procedure" => $historyResponse->appointmentHistory[0]['productoservicio'] ?? '',
                        "specialty" => $historyResponse->appointmentHistory[0]['especialidad'] ?? '',
                    ]],
                    'mode' => $historyResponse->appointmentHistory[0]['modalidad'],
                    'ubicacion' => $historyResponse->appointmentHistory[0]['ubicacion'],
                    'consultingRoom' => $historyResponse->appointmentHistory[0]['consultorio'],
                ];
                $action = "CONFIRMED";
                self::setAndSendEmail($conf_schedule->schedule->patientEmail, $data, $action);
            }

            $conf_schedule->indicator_confirmation = $request->confirmation;

            if ($request->has('reason_cancellation')) {
                $conf_schedule->reason_cancellation = json_encode($request->reason_cancellation);
            }
            $conf_schedule->save();

            return [
                "message" => "La cita se " . ($action == "CANCELLED" ? "canceló" : "confirmó") . " correctamente.<br>" .
                    "ID cita: {$request->idCita}<br>" .
                    "Ubicación: {$historyResponse->appointmentHistory[0]['codigosede']}<br>" .
                    "Doctor: {$historyResponse->appointmentHistory[0]['medico']}<br>" .
                    "Fecha: {$historyResponse->appointmentHistory[0]['fechacita']}<br>" .
                    "Hora: {$historyResponse->appointmentHistory[0]['horacita']}",
                "status_code" => Response::HTTP_OK
            ];
        } catch (\Throwable $e) {
            return ["message" => "Error en servinte: " . $e->getMessage(), "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR];
        }
    }

     /**
     * Calcula la fecha de fin a partir de una fecha inicio, una cantidad de citas y una frecuencia (diaria, semanal, quincenal o mensual).
     * @author:  Yulisa Jiménez
     * Fecha creación:  2025/05/11
     * @param data  fecha inicial de una agenda segmentada
     * @return array
     */
    public static function generateSegmentedDates($data): array
    {
        $startDate = Carbon::parse($data['start_date'])->setTimezone('America/Bogota');
        $numberDays = (int) $data['number_days'];
        $frequency = strtoupper($data['time_frequency']);

        if ($numberDays < 1) {
            Log::error('No se puede calcular la fecha final ya que no se recibio el número de días');
            return [];
        }

        $date_end = "";
        switch ($frequency) {
            case 'DAILY':
                $date_end = $startDate->copy()->addDays($numberDays);
                break;
            case 'WEEKLY':
                $date_end = $startDate->copy()->addDays($numberDays * 7);
                break;
            case 'FORTNIGHTLY':
                $date_end = $startDate->copy()->addDays($numberDays * 15);
                break;
            case 'MONTHLY':
                $date_end = $startDate->copy()->addDays($numberDays * 30);
                break;
        }

        return [
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' =>  $date_end->format('Y-m-d'),
        ];
    }

    /**
     * Maneja la cancelación con detección de bloqueo en Servinte
     */
    public static function handleCancellationLock(array $payload)
    {
        $servinteService = new ServinteService();

        try {

            $response = $servinteService->cancelAppointment($payload);

            return $response;
        } catch (\Throwable $e) {

            $errorMessage = strtolower($e->getMessage());

            if (str_contains($errorMessage, 'cncit') || str_contains($errorMessage, 'lock') || str_contains($errorMessage, 'bloqueo')) {

                
                PendingCancellation::updateOrCreate(
                    ['appointment_code' => $payload['idcita'] ?? $payload['appointmentDocument'] ?? null],
                    ['data' => $payload]
                );

                return [
                    "status_code" => 202,
                    "message" => "Cita pendiente por bloqueo en Servinte. Se reintentará automáticamente."
                ];
            }
            
            throw $e;
        }
    }

}
