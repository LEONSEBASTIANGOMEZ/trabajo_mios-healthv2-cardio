<?php

namespace App\Http\Controllers;

use App\Models\ConsultingRoom;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Models\DoctorSchedule;
use App\Models\TemporalSchedule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use  App\Http\Controllers\Controller;
use App\Managers\DoctorSchedulesManager;
use App\Models\DoctorProcedure;
use App\Models\HistoryCancelSchedule;
use App\Models\PendingSchedule;
use App\Models\Resource;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Response;
use App\Services\EtlService;
use App\Managers\SycnScheduleManager;

class DoctorScheduleController extends Controller
{
    private $controller;
    private $EtlService;

    public function __construct(Controller $controller)
    {
        $this->controller = $controller; //funciones generales
        $this->EtlService = new EtlService();
    }
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(DoctorSchedule::all());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // return $request;
            $rules = [
                'doctor_id'             => 'required',
                'speciality_id'         => 'required',
                // 'consulting_room_id'    => 'required',
                'dateStart'             => 'required',
                'dateEnd'               => 'required',
                'days'                  => 'required',
                'hourStart'             => 'required',
                'hourEnd'               => 'required',
                // 'type_programming_id'   => 'required|exists:type_programmings,id',
                'type_of_appointment'   => 'array',
                'type_of_appointment.*' => 'numeric|exists:resources,id',
                'agreement_types'       => 'array',
                'agreement_type.*'      => 'numeric|exists:resources,id',
                'accepted_procedures'   => 'array',
                'accepted_procedures.*' => 'numeric|exists:doctor_procedures,id'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $validatesDates = $this->validateDayOfTheWeek($request->dateStart, $request->dateEnd, $request->days);
                $hour_start = $request->hourStart . ':00';
                $hour_end = $request->hourEnd . ':00';
                $datesArray = array_map(fn($item) => $item['date'], (array)$validatesDates);
                $pending_schedules = PendingSchedule::whereTime('hour_start', '>=', $hour_start)
                    ->whereTime('hour_end', '<=', $hour_end)
                    ->whereIn('date', $datesArray)
                    ->where('state', 'pendiente')
                    ->where('doctor_id', $request->doctor_id)
                    ->where('speciality_id', $request->speciality_id)
                    ->get();


                if ($pending_schedules->isNotEmpty()) {
                    $this->validateScheduleDisponibility($pending_schedules);
                } else {
                    return $this->errorResponse("No se han encontrado agendas disponibles en este rango de fechas", 404);
                }

                $responseData = [];
                foreach ($pending_schedules as $pending_schedule) {
                    $data = DoctorSchedule::create([
                        'doctor_id' => $pending_schedule->doctor_id,
                        // *******************************************************************************
                        // ? Referencia al id de la tabla procedimientos (exámenes) por doctor
                        'speciality_id' => $request->procedure_id,
                        // *******************************************************************************
                        'consulting_room_id' => $pending_schedule->consulting_room_id,
                        'date' => $pending_schedule->date,
                        'data' => [
                            "start" => $pending_schedule->hour_start,
                            "end" => $pending_schedule->hour_end,
                            "day" => $pending_schedule->day
                        ],
                        'generate' => 0,
                        'type_programming_id' => $pending_schedule->type_programming_id,
                    ]);
                    $pending_schedule->state = "gestionado";
                    $pending_schedule->save();

                    $data->agreementTypes()->sync(
                        collect($request->agreement_types)->mapWithKeys(function ($agreement_type) {
                            return [$agreement_type => [
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]];
                        })->toArray()
                    );
                    $data->typeModes()->sync(
                        collect($request->type_of_appointment)->mapWithKeys(function ($type_of_appointment) {
                            return [$type_of_appointment => [
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]];
                        })->toArray()
                    );
                    $data->acceptedProcedures()->sync(
                        collect($request->accepted_procedures)->mapWithKeys(function ($accepted_procedure) {
                            return [$accepted_procedure => [
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]];
                        })->toArray()
                    );
                    // $this->generate($data->id);
                    array_push($responseData, $data);
                }
                $History = HistoryCancelSchedule::create([
                    'doctor_id'          => $request->doctor_id,
                    'action'             => 'Habilitar agenda',
                    'start_date'         => $request->dateStart . ' ' . $request->hourStart,
                    'end_date'           => $request->dateEnd . ' ' . $request->hourEnd,
                    'user_id'            => $request->rrhh_id,
                    'state_id'            => 11
                ]);

                return $this->successResponse($responseData, $request->all());
            }
        } catch (Exception $ex) {
            return response()->json(['error' => $ex->getMessage()], $ex->getCode() ?: 500);
        }
    }

    /**
     * Valida la disponibilidad de un consultorio de acuerdo a la fecha y valida la disponibilidad de un doctor
     * @author: Yulisa Jiménez
     * Fecha creación:  2025/05/13
     * @param  pending_schedules lista de agendas pendientes.
     * @return
     */
    private function validateScheduleDisponibility($pending_schedules)
    {
        foreach ($pending_schedules as $pending_schedule) {
            $DoctorSchedule = DoctorSchedule::where('date', $pending_schedule->date)
                ->where('consulting_room_id', $pending_schedule->consulting_room_id)
                ->get();
            if (sizeof($DoctorSchedule)) {
                $start  = strtotime($pending_schedule->hour_start);
                $end    = strtotime($pending_schedule->hour_end);
                foreach ($DoctorSchedule as $value) {
                    $register_start = strtotime($value->data['start']);
                    $register_end   = strtotime($value->data['end']);
                    if (($value->doctor_id != $pending_schedule->doctor_id) &&   ((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                        throw new \Exception("El horario " . $value->data['start'] . " - " . $value->data['end'] . " en el consultorio " . $value->consulting_room->name . ", para la fecha " . $pending_schedule->date . " ya se encuentra ocupado ", 413);
                    }
                    if (($value->doctor_id = $pending_schedule->doctor_id) &&   ((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                        throw new \Exception("El horario ya se encontraba generado", 413);
                    }
                }
            }

            $doctorScheduleOwn = DoctorSchedule::where('date', $pending_schedule["date"])
                ->where('doctor_id', $pending_schedule->doctor_id)
                ->get();


            if (sizeof($doctorScheduleOwn)) {
                $start  = strtotime($pending_schedule->hour_start);
                $end    = strtotime($pending_schedule->hour_end);
                foreach ($doctorScheduleOwn as $value) {
                    $register_start = strtotime($value->data['start']);
                    $register_end   = strtotime($value->data['end']);
                    if (((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                        // return $this->errorResponse("El horario " . $value->data['start'] . " - " . $value->data['end'] . " en el consultorio " . $value->consulting_room->name . ", para la fecha " . $value->date." ya se encuentra ocupado por el doctor ".$value->doctor->first_name." ".$value->doctor->last_name, 413);
                        throw new \Exception("El doctor " . $value->doctor->first_name . " " . $value->doctor->last_name . " ya tiene citas asignadas en el consultorio " . $value->consulting_room->name . " en el rango horario " . $value->data['start'] . " - " . $value->data['end'] . " para la fecha " . $value->date . ".", 413);
                    }
                }
            }
        }
    }

    /**
     * Funcion que extrae las fechas que corresponden a los dias seleccionados en un rango de fechas.
     * @author:  Jair Celis
     * Fecha creación:  2022/04/13
     * @param  dateStart fecha de inicio.
     * @param  dateStart fecha de finalizacion.
     * @return days dias a verificar en formato numero.
     */
    public function validateDayOfTheWeek($dateStart, $dateEnd, $days)
    {
        $dates = [];
        $dateStart = date_format(date_create($dateStart), 'Y-m-d');
        $dateStartOriginal = $dateStart;
        $dateEnd = date_format(date_create($dateEnd), 'Y-m-d');
        foreach ($days as $day) {
            $dateStart = $dateStartOriginal;
            do {
                $dateStartDay = date("N", strtotime($dateStart));

                if ($dateStartDay == $day) {
                    $dateObj = [
                        "date" => $dateStart,
                        "day" => $day
                    ];
                    array_push($dates, $dateObj);
                }
                $dateStart = date('Y-m-d', strtotime($dateStart . '+1 day'));
            } while ($dateStart <= $dateEnd);
        }
        return $dates;
    }

    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (DoctorSchedule::find($id)) {
                $response = DoctorSchedule::find($id);
                return $this->successResponse($response, $id);
            } else {
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorSchedule $DoctorSchedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'                 => 'required',
            'doctor_id'            => 'required',
            'speciality_id'      => 'required',
            'consulting_room_id' => 'required',
            'preferent'          => 'required',
            'data'               => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                DoctorSchedule::where('id', $request->id)->update($request->all());
                $response = DoctorSchedule::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    public function generate($id)
    {
        $doctorSchedule = DoctorSchedule::find($id);

        $start_date = date("Y-m-d", strtotime($doctorSchedule->date));

        $start = date("H:i", strtotime($doctorSchedule->data['start']));
        $start = strtotime($start);
        $end = date("H:i", strtotime($doctorSchedule->data['end']));
        $end = strtotime($end);

        $campaignId = ConsultingRoom::find($doctorSchedule->consulting_room_id);

        while ($start < $end) {
            $start      = date("H:i", $start);
            $start_time = $start;
            $start      = strtotime($start . "+ 5 minute");
            $end_time   = date("H:i", $start);

            TemporalSchedule::create([
                "doctor_id" => $doctorSchedule->doctor_id,
                "state" => 11,
                "start" => date('Y-m-d H:i:s', strtotime("$start_date $start_time")),
                "end" => date('Y-m-d H:i:s', strtotime("$start_date $end_time")),
                "speciality_id" => $doctorSchedule->speciality_id,
                "campaign_id" => $campaignId->campaign_id,
                "consulting_room_id" => $doctorSchedule->consulting_room_id
            ]);
        }

        $doctorSchedule->generate = 1;
        $doctorSchedule->save();

        return array(
            'message' => "Registros insertados exitosamente.",
            'status => 200'
        );
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroyConfirmed(Request $request)
    {
        $id = $request->id;
        try {
            $doctorSchedule = DoctorSchedule::find($id);
            $start_date = date("Y-m-d", strtotime($doctorSchedule->date));
            $start = date("H:i", strtotime($doctorSchedule->data['start']));
            $start = strtotime($start);
            $end = date("H:i", strtotime($doctorSchedule->data['end']));
            $end = strtotime($end);
            $start      = date("H:i", $start);
            $start_time = $start;
            // $start      = strtotime($start . "+ 5 minute");
            $end_time   = date("H:i", $end);
            if ($doctorSchedule) {
                $totalTemporalSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                    ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                    ->where('start', '<', date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                    ->where('speciality_id', $doctorSchedule->speciality_id)
                    ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                    ->get();

                $permitTemporalSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                    ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                    ->where('start', '<', date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                    ->where('speciality_id', $doctorSchedule->speciality_id)
                    ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                    ->whereIn('state', [11, 14])
                    ->get();

                if (count($totalTemporalSchedules) == count($permitTemporalSchedules)) {
                    //Consulta pending schedule que coincida 
                    $pending = PendingSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                        ->whereDate('date', $start_date)
                        ->where('hour_start', date('H:i:s', strtotime($start_time)))
                        ->where('hour_end', date('H:i:s', strtotime($end_time)))
                        //->where('speciality_id', $doctorSchedule->speciality_id)
                        ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                        ->first();
                    if ($pending) {
                        $pending->state = "pendiente";
                        $pending->save();
                    }

                    DoctorSchedule::where('id', $id)->delete();
                    $temp = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                        ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                        ->where('start', '<', date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                        ->where('speciality_id', $doctorSchedule->speciality_id)
                        ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                        ->delete();

                    $History = HistoryCancelSchedule::create([
                        'doctor_id'          => $request->doctor_id,
                        'action'             => 'Eliminacion horario',
                        'start_date'         => Carbon::parse($request->date_start . ' ' . $request->hour_start)->format('Y-m-d H:i:s'),
                        'end_date'           => Carbon::parse($request->date_start . ' ' . $request->hour_end)->format('Y-m-d H:i:s'),
                        'user_id'            => $request->rrhh_id,
                        'state_id'            => 14
                    ]);

                    return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
                } else {
                    return $this->errorResponse('Agenda ocupada, primero bloquee o libere la agenda', 400);
                }
                // DoctorSchedule::where('id', $id)->delete();
                // return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (DoctorSchedule::onlyTrashed()->find($id)) {
                    return $this->errorResponse('El recurso ya fue eliminado con anterioridad utilice el método restore si desea recuperarlo', 400);
                } else {
                    return $this->errorResponse('No existe el recurso requerido', 400);
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar eliminar el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso.', 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (DoctorSchedule::find($id)) {
                DoctorSchedule::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (DoctorSchedule::onlyTrashed()->find($id)) {
                    return $this->errorResponse('El recurso ya fue eliminado con anterioridad utilice el método restore si desea recuperarlo', 400);
                } else {
                    return $this->errorResponse('No existe el recurso requerido', 400);
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar eliminar el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso.', 500);
        }
    }

    /**
     * Restore the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (DoctorSchedule::onlyTrashed()->find($id)) {
                DoctorSchedule::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (DoctorSchedule::find($id)) {
                    return $this->errorResponse('El recurso no ha sido eliminado con anterioridad', 400);
                } else {
                    return $this->errorResponse('El recurso no existe', 400);
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar eliminar el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso.', 500);
        }
    }



    /**
     * Display a listing of the resource paginate.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/01
     * @return \Illuminate\Http\Response
     */
    public function paginate($per_page)
    {
        try {
            return $this->successResponse(DoctorSchedule::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by consultingRoom.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/02
     * @return \Illuminate\Http\Response
     */
    public function doctorByConsultingRoom($consultingRoom)
    {
        try {
            return $this->successResponse(DoctorSchedule::where('consulting_room_id', $consultingRoom)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function doctorScheduleByDoctor($doctor_id)
    {
        try {
            $today = date('Y-m-d');
            $schedules = DoctorSchedule::where('doctor_id', $doctor_id)
                ->where('date', '>=', $today)
                ->get();

            foreach ($schedules as $schedule) {
                $schedule->dateStart = $schedule->date . " " . $schedule->data['start'];
                $schedule->start = $schedule->data['start'];
            }
            $schedules->sortBy('dateStart');
            return $this->successResponse($schedules);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Temporal for test.
     * @author:  Los de sena
     * Fecha creación:  2024/12/12
     * @return \Illuminate\Http\Response
     */
    public function doctorScheduleObtainagendas(Request $request)
    {
        $rules = [
            'doctor_id' => 'required|integer|exists:doctors,id',
            'speciality_id' => 'required|integer|exists:schedules,speciality_id',
            'procedure_id' => 'required|integer|exists:schedules,procedure_id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(), 422);
        }

        $doctor_id = $request->input('doctor_id');
        $speciality_id = $request->input('speciality_id');
        $procedure_id = $request->input('procedure_id');

        $schedules = TemporalSchedule::where('doctor_id', $doctor_id)
            ->where('start', '>=', date('Y-m-d'))
            ->where('speciality_id', $speciality_id)
            ->where('procedure_id', $procedure_id)
            ->whereIn('state', [11, 12])
            ->get();

        if ($schedules->isEmpty()) {
            return $this->errorResponse('No se encontraron horarios para los criterios proporcionados.', 404);
        }

        $existingCode = ConsultingRoom::where('id', $doctor_id)->first();

        if (!$existingCode) {
            return $this->errorResponse('Consulting Room no encontrado.', 404);
        }

        $codes = $schedules->pluck('tipo_programacion_code')->unique();

        $durations = Resource::whereIn('code', $codes)->pluck('duration', 'code');

        $response = $schedules->map(function ($schedule) use ($doctor_id, $speciality_id, $procedure_id, $existingCode, $durations) {
            return [
                'temporal_schedule_id' => $schedule->id,
                'doctor_id' => $doctor_id,
                'speciality_id' => $speciality_id,
                'procedure_id' => $procedure_id,
                'status' => $schedule->state,
                'consulting_room_code' => $existingCode->code,
                'start' => date('H:i', strtotime($schedule->start)),
                'datestart' => $schedule->start,
                'tipo_programacion_code' => $schedule->tipo_programacion_code,
                'duration' => $durations[$schedule->tipo_programacion_code] ?? null,
            ];
        });

        return $this->successResponse($response);
    }


    /**
     * Obtiene las fechas y salas de consulta de un doctor para una especialidad específica.
     *
     * Esta función consulta las agendas de un doctor basado en un ID de procedimiento doctor-especialidad.
     * Retorna una respuesta JSON con los registros filtrados o un mensaje de error en caso de fallo.
     *
     * @param int $doctor_procedure_id El ID del procedimiento que vincula al doctor con su especialidad.
     * @throws \Throwable En caso de que ocurra un error durante la consulta de los registros.
     * @return \Illuminate\Http\JsonResponse La respuesta JSON con los registros o un mensaje de error.
     * @author Neyder Martinez
     * @date 07/01/2025
     */
    public function getDoctorScheduleDatesByConsultingRoom($doctor_procedure_id, Request $request)
    {
        try {
            $doctor_procedure_id = explode(',', $doctor_procedure_id);
            $input = $request->all();
            $input["agreement_type"] = !isset($input["agreement_type"]) ? null : $input["agreement_type"];
            $input["type_mode"] = !isset($input["type_mode"]) ? null : $input["type_mode"];

            $validator = Validator::make($input, [
                'agreement_type' => 'required|numeric|exists:resources,id',
                'type_mode' => 'required|numeric|exists:resources,id'
            ], [
                'agreement_type.required' => 'Tipo de convenio requerido.',
                'type_mode.required' => 'Tipo de modalidad requerido.'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    "errors" => implode(', ', $validator->errors()->all()),
                    "status_code" => Response::HTTP_BAD_REQUEST
                ], Response::HTTP_BAD_REQUEST);
            }

            // Obtener procedimientos del doctor
            $doctorProcedure = DoctorProcedure::whereIn("id", $doctor_procedure_id)->get();

            if (!$doctorProcedure || $doctorProcedure->isEmpty()) {
                return $this->errorResponse('El código del doctor-especialidad no existe', 404);
            }
            // Consultar los horarios del doctor
            $doctorSchedules = DoctorSchedule::with([
                'consulting_room',
                'typeProgramming',
                'acceptedProcedures',
                'agreementTypes',
                'typeModes'
            ])
                ->whereIn('doctor_id', $doctorProcedure->pluck('doctor_id')->toArray())
                ->where(function ($query) use ($doctorProcedure) {
                     return $query->whereIn('speciality_id', $doctorProcedure->pluck('id')->toArray())
                        ->orWhereNull('speciality_id');
                })
                ->whereDate('date', '>=', Carbon::today())
                ->get();

            if ($doctorSchedules->isEmpty()) {
                throw new Exception(json_encode([
                    "message" => "No se encontraron agendas disponibles."
                ]), Response::HTTP_NOT_FOUND);
            }
            // Filtrar horarios
            $filteredSchedules = $doctorSchedules->filter(function ($schedule) use ($doctorProcedure, $input, $doctor_procedure_id) {

                // Validar procedimientos aceptados
                if (is_null($schedule->speciality_id)){
                    $validProcedures = $schedule->acceptedProcedures()
                        ->pluck('doctor_procedure_id')
                        ->intersect($doctorProcedure->pluck('id'))
                        ->isNotEmpty();
                        if (!$validProcedures) return false;
                } else{
                        if (in_array($schedule->speciality_id, $doctor_procedure_id) && count($doctor_procedure_id) != 1 ) return false;
                }
                // Validar tipo de acuerdo
                $agreementTypes = $schedule->agreementTypes->pluck('id');
                if (!$agreementTypes->isNotEmpty() && !$agreementTypes->contains($input['agreement_type'])) return false;
                
                // Validar tipo de modalidad
                $typeModes = $schedule->typeModes->pluck('id');
               
                if (!$typeModes->isNotEmpty() && !$typeModes->contains($input['type_mode'])) return false;
                return true;
            });

            if ($filteredSchedules->isEmpty()) {
                throw new Exception(json_encode([
                    "message" => "No se encontraron fechas disponibles para el examen"
                ]), Response::HTTP_NOT_FOUND);
            }

            // Formatear respuesta
            $result = $filteredSchedules->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'consulting_room_id' => $schedule->consulting_room->id,
                    'consulting_room_date_name' => "{$schedule->date} - {$schedule->consulting_room->name}",
                    'consulting_room_date' => "{$schedule->date}",
                    'consulting_room_code' => $schedule->consulting_room->code,
                    'type_programming_id' => $schedule->typeProgramming->id,
                    'type_programming_name' => $schedule->typeProgramming->name,
                    'doctor_id' => $schedule->doctor_id,
                    'speciality_id' => $schedule->speciality_id
                ];
            })->unique(function ($item) {
                return $item['consulting_room_id'] . $item['consulting_room_date'];
            })->sortBy('consulting_room_date')->values();

            return $this->successResponse($result);
        } catch (Exception $e) {
            Log::error('Error al obtener las agendas del doctor: ' . $e->getMessage(), [
                'doctor_procedure_id' => $doctor_procedure_id,
                'trace' => $e->getTraceAsString()
            ]);

            $statusCode = $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;
            return response()->json(json_decode($e->getMessage()), $statusCode);
        }
    }
    /**
     * Obtiene las agendas disponibles de un doctor para un recurso específico(tiempo de duracion de la cita).
     *
     * La función valida la existencia del horario del doctor y del recurso(tiempo de duracion de la cita).
     * Calcula los intervalos disponibles dentro del horario del doctor, garantizando que no se crucen
     * con horarios ya ocupados o reservados.
     *
     * @param int $doctor_procedure_id ID del procedimiento del doctor. (ese dato es el id de la tabla)
     * @param int $resource_id ID del recurso.
     * @return \Illuminate\Http\JsonResponse Respuesta con las agendas disponibles o un mensaje de error.
     * @author Neyder Martinez
     * @date 07/01/2025
     */
    public function getDoctorScheduleAvailableAgendas(
        $doctor_schedule_id,
        $type_programming_id,
        Request $request,
        SycnScheduleManager $manager
    ) {
        try {
            $doctorSchedule = DoctorSchedule::with("acceptedProcedures")
                ->where("date", $request->date)
                ->where("doctor_id", $request->doctor_id)
                ->where("consulting_room_id", $request->consulting_room_id)
                ->get();

            $params = [
                "codigoMedico" => $request->codigoMedico,
                "codigoEspecialidad" => $request->codigoEspecialidad,
                "fecha_inicio" => $request->date,
                "fecha_fin" => $request->date,
                "doctor_id" => $request->doctor_id
            ];
        
            try {
                $manager->syncrOnTime($params);
            } catch (\Throwable $e) {
                // Log del error para revisar luego
                \Log::error("Error sincronizando con ETL", [
                    "params" => $params,
                    "error"  => $e,
                ]);
            }
            
            // Obtener horarios ocupados
            $occupiedTimes = TemporalSchedule::where('doctor_id', $request->doctor_id)
                ->where('consulting_room_id', $request->consulting_room_id)
                ->whereDate('start', $request->date)
                ->whereIn('state', [12, 13, 58]) 
                ->pluck('start')
                ->map(function ($time) {
                    return Carbon::parse($time)->format('H:i');
                })
                ->toArray();

            // Obtener horarios disponibles y filtrar
            $availableIntervals = DoctorSchedulesManager::setAddMinutes($request->add_minutes)
                ->setProcedures($request->procedures)
                ->searchOccupiedAgendas($doctorSchedule, $type_programming_id)
                ->getAvailableAgendas()
                ->collapse()
                ->filter(function ($interval) use ($occupiedTimes) {
                    return !in_array($interval['start'], $occupiedTimes);
                })
                ->values();

            return $this->successResponse($availableIntervals);
        } catch (Exception $e) {
            if ($e->getCode()) {
                return $this->errorResponse($e->getMessage(), $e->getCode());
            }
            Log::error('Error al obtener las agendas disponibles: ' . $e->getMessage(), [
                'doctor_procedure_id' => $doctor_schedule_id,
                'type_programming_id' => $type_programming_id,
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->errorResponse(
                'Ocurrió un error al obtener las agendas disponibles. Intenta de nuevo más tarde.',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function doctorScheduleByCodeDoctor($code_doctor)
    {
        try {
            $today = date('Y-m-d');
            $doctor = Doctor::where('code', $code_doctor)->first();
            $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
                ->where('date', '>=', $today)
                ->get();

            foreach ($schedules as $schedule) {
                $schedule->dateStart = $schedule->date . " " . $schedule->data['start'];
            }
            $schedules->sortBy('dateStart');
            return $this->successResponse($schedules);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function doctorScheduleBySpecialityDoctor($speciality_id, $doctor_id)
    {
        try {
            return $this->successResponse(DoctorSchedule::where('speciality_id', $speciality_id)->where('doctor_id', $doctor_id)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function blockSchedules(Request $request)
    {

        $dateStart = date_format(date_create($request->dateStart), 'Y-m-d');
        $dateEnd = date_format(date_create($request->dateEnd), 'Y-m-d');
        $hourStart =  date("H:i", strtotime($request->hourStart));
        $hourEnd =  date("H:i", strtotime($request->hourEnd));

        $temporalSchedules = TemporalSchedule::where('doctor_id', '=', $request->doctorId)
            ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
            ->where('start', '<', date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
            ->get();

        if (sizeof($temporalSchedules) == 0) {
            return $this->errorResponse("No se encontraron agendas para bloquear en el rango: " . $dateStart . "-" . $dateEnd . " " . $request->hourStart . "-" . $request->hourEnd, 413);
        }

        $temporalSchedulesAvailables = $temporalSchedules->where('state', 11);

        foreach ($temporalSchedules as $temporal) {
            $temporal->state = 14;
            $temporal->save();
        }

        $History = HistoryCancelSchedule::create([
            'doctor_id'          => $request->doctorId,
            'action'             => 'Bloqueo',
            'start_date'         => $dateStart . ' ' . $request->hourStart,
            'end_date'           => $dateEnd . ' ' . $request->hourEnd,
            'user_id'            => $request->user_id,
            'state_id'            => 14
        ]);

        $temporalSchedulesBusy = $temporalSchedules->whereIn('state', [12, 13, 58]);

        $data = [
            "temporalSchedulesAvailables" => $temporalSchedulesAvailables,
            "temporalSchedulesBusy" => $temporalSchedulesBusy
        ];
        return $this->successResponse($data, 200);
    }

    public function unlockSchedules(Request $request)
    {
        $dateStart = date_format(date_create($request->dateStart), 'Y-m-d');
        $dateEnd = date_format(date_create($request->dateEnd), 'Y-m-d');
        $hourStart =  date("H:i", strtotime($request->hourStart));
        $hourEnd =  date("H:i", strtotime($request->hourEnd));

        $temporalSchedules = TemporalSchedule::where('doctor_id', '=', $request->doctorId)
            ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
            ->where('start', '<', date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
            ->where('state', 14)
            ->get();

        $temporalSchedulesSelecteds = TemporalSchedule::where('doctor_id', '=', $request->doctorId)
            ->where('start', '>=', date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
            ->where('start', '<', date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
            ->where('state', 12)
            ->whereNull('client_id')
            ->get();

        $temporalSchedules = $temporalSchedules->concat($temporalSchedulesSelecteds);

        if (sizeof($temporalSchedules) == 0) {
            return $this->errorResponse("No se encontraron agendas para desbloquear en el rango: " . $dateStart . "-" . $dateEnd . " " . $request->hourStart . "-" . $request->hourEnd, 413);
        }

        $temporalSchedulesAvailables = $temporalSchedules->where('state', 14);

        foreach ($temporalSchedules as $temporal) {
            $temporal->state = 11;
            $temporal->save();
        }

        // $temporalSchedulesBusy = $temporalSchedules->whereIn('state',[12,13,58]);
        $History = HistoryCancelSchedule::create([
            'doctor_id'          => $request->doctorId,
            'action'             => 'Desbloqueo',
            'start_date'         => $dateStart . ' ' . $request->hourStart,
            'end_date'           => $dateEnd . ' ' . $request->hourEnd,
            'user_id'            => $request->user_id,
            'state_id'            => 11
        ]);

        $data = [
            "temporalSchedulesAvailables" => $temporalSchedulesAvailables,
            "temporalSchedulesBusy" => ''
        ];
        return $this->successResponse($data, 200);
    }
    /**  Administrar medicos
     * date 13/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?doctor_id=14&medical_center_id&procedure_id&date_start&date_end
     * @link http://127.0.0.1:8007/api/seeSchedulesDoctor?doctor_id=14&medical_center_id&procedure_id&date_start&date_end
     * @return \Illuminate\Http\Response |
     * @example {
     *    "id": 96206,
     *    "date_start": "2022-12-10",
     *    "hour_start": "09:10:00",
     *    "hour_end": "10:10:00",
     *    "medical_center": "Clínica del Country",
     *    "living_room": "SALA CARDIOLOGIA",
     *    "speciality": "CARDIOLOGIA",
     *    "procedure": "ECOCARDIOGRAMA CORTOCIRCUITOS"
     *},
     */

    public function seeSchedulesByDoctor(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            //información de acuerdo a los filtros
            $data =  DoctorSchedule::get_search_schedule_by_doctor($request);

            //Paginador con Paginator crado en el controlador general en caso de tener errores con Eloquent ($items, $perPage = 5, $page = null, $options = [],$total_items = null)
            $response = $this->controller->paginateTwo($data['data'], $per_page, $page, [], $data['total_items']);

            return $this->successResponse($response);
        } catch (\Throwable $th) {
            Log::error('FALLA EN LA FUNCIÓN seeSchedulesByDoctor  DEL CONTROLADOR  DoctorScheduleController:' . $th->getMessage());
            Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DSC0002', $th->getMessage(), 400);
        }
    }
}
