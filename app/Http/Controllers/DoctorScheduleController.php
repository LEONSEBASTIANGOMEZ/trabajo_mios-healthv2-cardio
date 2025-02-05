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
use App\Models\DoctorProcedure;
use App\Models\HistoryCancelSchedule;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\TypeProgramming;
use App\Utils\Helpers;
use Carbon\Carbon;
use Illuminate\Http\Response;

class DoctorScheduleController extends Controller
{
    public function __construct(Controller $controller)
    {
        $this->controller = $controller; //funciones generales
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
        // return $request;
        $rules = [
            'doctor_id'             => 'required',
            'speciality_id'         => 'required',
            'consulting_room_id'    => 'required',
            'dateStart'             => 'required',
            'dateEnd'               => 'required',
            'days'                  => 'required',
            'hourStart'             => 'required',
            'hourEnd'               => 'required',
            'type_programming_id'   => 'required|exists:type_programmings,id',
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
                foreach ($validatesDates as $validatesDate) {
                    $DoctorSchedule = DoctorSchedule::where('date', $validatesDate["date"])
                                                    ->where('consulting_room_id', $request->consulting_room_id)
                                                    ->get();
                    if(sizeof($DoctorSchedule)){
                        $start  = strtotime($request->hourStart);
                        $end    = strtotime($request->hourEnd);
                        foreach ($DoctorSchedule as $value) {
                            $register_start = strtotime($value->data['start']);
                            $register_end   = strtotime($value->data['end']);
                            if (($value->doctor_id != $request->doctor_id) &&   ((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                                return $this->errorResponse("El horario " . $value->data['start'] . " - " . $value->data['end'] . " en el consultorio " . $value->consulting_room->name . ", para la fecha " . $request->date." ya se encuentra ocupado ", 413);
                            }
                            if (($value->doctor_id = $request->doctor_id) &&   ((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                                return $this->errorResponse("El horario ya se encontraba generado", 413);
                            }
                        }
                    }

                    $doctorScheduleOwn = DoctorSchedule::where('date', $validatesDate["date"])
                                                        ->where('doctor_id', $request->doctor_id)
                                                        ->get();


                    if(sizeof($doctorScheduleOwn)){
                        $start  = strtotime($request->hourStart);
                        $end    = strtotime($request->hourEnd);
                        foreach ($doctorScheduleOwn as $value) {
                            $register_start = strtotime($value->data['start']);
                            $register_end   = strtotime($value->data['end']);
                            if (((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                                // return $this->errorResponse("El horario " . $value->data['start'] . " - " . $value->data['end'] . " en el consultorio " . $value->consulting_room->name . ", para la fecha " . $value->date." ya se encuentra ocupado por el doctor ".$value->doctor->first_name." ".$value->doctor->last_name, 413);
                                return $this->errorResponse("El doctor ".$value->doctor->first_name." ".$value->doctor->last_name." ya tiene citas asignadas en el consultorio ".$value->consulting_room->name." en el rango horario ".$value->data['start'] . " - " . $value->data['end']." para la fecha ".$value->date.".", 413);
                            }
                        }
                    }
                }
                $responseData = [];
                foreach ($validatesDates as $validatesDate) {
                    $data = DoctorSchedule::create([
                        'doctor_id' => $request->doctor_id,
                        // *******************************************************************************
                        // ? Referencia al id de la tabla procedimientos (exámenes) por doctor
                        'speciality_id' => $request->procedure_id,
                        // *******************************************************************************
                        'consulting_room_id' => $request->consulting_room_id,
                        'date' => $validatesDate["date"],
                        'data' => [
                                    "start" => $request->hourStart,
                                    "end" => $request->hourEnd,
                                    "day" => $validatesDate["day"]
                        ],
                        'generate' => 0,
                        'type_programming_id' => $request->type_programming_id,
                    ]);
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
                    'start_date'         => $request->dateStart.' '.$request->hourStart,
                    'end_date'           => $request->dateEnd.' '.$request->hourEnd,
                    'user_id'            => $request->rrhh_id,
                    'state_id'            => 11
                ]);

                return $this->successResponse($responseData, $request->all());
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
    public function validateDayOfTheWeek($dateStart, $dateEnd, $days){
        $dates = [];
        $dateStart= date_format(date_create($dateStart), 'Y-m-d');
        $dateStartOriginal = $dateStart;
        $dateEnd= date_format(date_create($dateEnd), 'Y-m-d');
        foreach ($days as $day) {
            $dateStart = $dateStartOriginal;
            do {
                $dateStartDay = date("N", strtotime($dateStart));

                if($dateStartDay == $day){
                    $dateObj = [
                        "date" => $dateStart,
                        "day" => $day
                    ];
                    array_push($dates, $dateObj);
                }
                $dateStart = date('Y-m-d', strtotime($dateStart . '+1 day'));
            }while ($dateStart <= $dateEnd);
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

    public function generate($id){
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
                "doctor_id"=> $doctorSchedule->doctor_id,
                "state"=> 11,
                "start"=> date('Y-m-d H:i:s', strtotime("$start_date $start_time")),
                "end"=> date('Y-m-d H:i:s', strtotime("$start_date $end_time")),
                "speciality_id"=> $doctorSchedule->speciality_id,
                "campaign_id"=> $campaignId->campaign_id,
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
                ->where('start','>=',date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                ->where('start','<',date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                ->where('speciality_id', $doctorSchedule->speciality_id)
                ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                ->get();

                $permitTemporalSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                                                            ->where('start','>=',date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                                                            ->where('start','<',date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                                                            ->where('speciality_id', $doctorSchedule->speciality_id)
                                                            ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                                                            ->whereIn('state', [11,14])
                                                            ->get();

                if(count($totalTemporalSchedules) == count($permitTemporalSchedules)){

                    DoctorSchedule::where('id', $id)->delete();
                    $temp = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                    ->where('start','>=',date('Y-m-d H:i:s', strtotime("$start_date $start_time")))
                    ->where('start','<',date('Y-m-d H:i:s', strtotime("$start_date $end_time")))
                    ->where('speciality_id', $doctorSchedule->speciality_id)
                    ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                    ->delete();

                    $History = HistoryCancelSchedule::create([
                        'doctor_id'          => $request->doctor_id,
                        'action'             => 'Eliminacion horario',
                        'start_date'         => $request->date_start.' '.$request->hour_start,
                        'end_date'           => $request->date_start.' '.$request->hour_end,
                        'user_id'            => $request->rrhh_id,
                        'state_id'            => 14
                    ]);

                    return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
                }else{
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
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.' , 500);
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
                                        ->where('date','>=',$today)
                                        ->get();

            foreach ($schedules as $schedule) {
                $schedule->dateStart = $schedule->date ." ". $schedule->data['start'];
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
            $doctorProcedure = DoctorProcedure::whereIn("id", $doctor_procedure_id)->get();
            if (!$doctorProcedure) {
                return $this->errorResponse('El código del doctor-especialidad no existe', 404);
            }
            // Consultar los horarios del doctor vinculados a la especialidad y sala de consulta
            $doctorSchedule = DoctorSchedule::with('consulting_room', 'agreementTypes:id', 'typeModes:id', 'acceptedProcedures:id')
            ->where('doctor_id', $doctorProcedure->pluck('doctor_id')->toArray())
            // ******************************************************************************************
            // ? Referencia al id de la tabla procedimientos (exámenes) por doctor
            ->where(function ($query) use ($doctorProcedure) {
                return $query->where('speciality_id', $doctorProcedure->pluck('id')->toArray())
                ->orWhereNull('speciality_id');
            })
            // ******************************************************************************************
            ->whereDate('date', '>=', Carbon::today())
            ->orderBy('date')
            ->get()
            ->filter(function ($schedule) use ($doctorProcedure) {
                $acceptedProcedures = $schedule->acceptedProcedures()
                ->pluck('doctor_procedures.id')->toArray();
                if (is_null($schedule->speciality_id)) {
                    $ids = $doctorProcedure->pluck('id')->toArray();
                    $matches = 0;
                    if (count($acceptedProcedures)) {
                        foreach ($ids as $id) {
                            if (in_array($id, $acceptedProcedures)) {
                                $matches++;
                            }
                        }
                        if ($matches) {
                            return true;
                        }
                        return false;
                    }
                    return false;
                } else {
                    return true;
                }
            })
            ->filter(function ($schedule) use ($input) {
                $agreementTypes = $schedule->agreementTypes()->pluck("resources.id")->toArray();
                $exist = in_array($input["agreement_type"], $agreementTypes);
                if (!count($agreementTypes) || $exist) {
                    return true;
                }
                return false;
            })->filter(function ($schedule) use ($input) {
                $typeModes = $schedule->typeModes()->pluck("resources.id")->toArray();
                $exist = in_array($input["type_mode"], $typeModes);
                if (!count($typeModes) || $exist) {
                    return true;
                }
                return false;
            })
            ->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'consulting_room_id' => $schedule->consulting_room->id,
                    'consulting_room_date_name' => "{$schedule->date} - {$schedule->consulting_room->name}",
                    'consulting_room_date' => "{$schedule->date}",
                    'consulting_room_code' => $schedule->consulting_room->code,
                    'type_programming_id' => $schedule->typeProgramming->id,
                    'type_programming_name' => $schedule->typeProgramming->name
                ];
            })->values();

            return $this->successResponse($doctorSchedule);

        } catch (\Throwable $e) {
            Log::error('Error al obtener las agendas del doctor: ' . $e->getMessage(), [
                'doctor_procedure_id' => $doctor_procedure_id,
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse('Ocurrió un error al obtener las agendas. Intente de nuevo más tarde.', 500);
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
        Request $request
    )
    {
        try {
            $doctorSchedule = DoctorSchedule::with("acceptedProcedures")->find($doctor_schedule_id);

            if (Carbon::parse($doctorSchedule->date)->isBefore(Carbon::today())) {
                return $this->errorResponse('La fecha del horario del doctor es: '. $doctorSchedule->date .', esta no puede ser anterior a la fecha actual: '.  Carbon::today()->toDateString(), 400);
            }

            if (!$doctorSchedule) {
                return $this->errorResponse('Horario del doctor no encontrado', 404);
            }

            $typeProgramming = TypeProgramming::find($type_programming_id);
            if (!$typeProgramming) {
                return $this->errorResponse('Recurso no encontrado', 404);
            }

            $hourStart = $doctorSchedule->data['start'] ?? null;
            $hourEnd = $doctorSchedule->data['end'] ?? null;
            $date = $doctorSchedule->date;

            if (!$hourStart || !$hourEnd) {
                return $this->errorResponse('Datos de inicio o fin del horario no encontrados', 400);
            }

            // Convertir horas a minutos
            $proceduresToCount = gettype($request->procedures) === 'string' ? json_decode($request->procedures) : $request->procedures;
            $proceduresToCount = count($proceduresToCount);
            $durationInMinutes = $this->timeToMinutes($typeProgramming->duration);
            $durationInMinutes  = $durationInMinutes * $proceduresToCount;
            $startMinutes = $this->timeToMinutes($hourStart);
            $endMinutes = $this->timeToMinutes($hourEnd);

            if ($startMinutes >= $endMinutes) {
                return $this->errorResponse('El horario de inicio es mayor o igual al de fin', 400);
            }

            // Obtener horarios ocupados
            $occupiedSchedules = Schedule::where('doctor_id', $doctorSchedule->doctor_id);
            // *****************************************************************
            // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
            if (isset($doctorSchedule->speciality_service->speciality_id)) {
                $occupiedSchedules = $occupiedSchedules->where('speciality_id', $doctorSchedule->speciality_service->speciality_id);
            }
            // *****************************************************************
            $occupiedSchedules = $occupiedSchedules->where('consulting_room_id', $doctorSchedule->consulting_room_id)
            ->whereIn('state', [12, 13]) // Estados ocupados
            ->whereDate('start', $date)
            ->orderBy('start')
            ->get(['start', 'end', 'speciality_id', 'procedure_id'])
            ->filter(function ($schedule) use ($doctorSchedule) {
                if (isset($doctorSchedule->speciality_service->speciality_id)) return true;
                $acceptedProcedures = $doctorSchedule->acceptedProcedures()
                ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
                ->pluck("doctor_procedures.procedure_id")->toArray();
                if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
                return false;
            });

            // Obtener horarios reservados
            $reservedSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id);
            // *****************************************************************
            // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
            if (isset($doctorSchedule->speciality_service->speciality_id)) {
                $reservedSchedules = $reservedSchedules->where('speciality_id', $doctorSchedule->speciality_service->speciality_id);
            }
            // *****************************************************************
            $reservedSchedules = $reservedSchedules->where('consulting_room_id', $doctorSchedule->consulting_room_id)
            ->whereIn('state', [11, 12])
            ->whereDate('start', '=', $date)
            ->orderBy('start')
            ->get(['start', 'end', 'speciality_id', 'procedure_id'])
            ->filter(function ($schedule) use ($doctorSchedule) {
                if (isset($doctorSchedule->speciality_service->speciality_id)) return true;
                $acceptedProcedures = $doctorSchedule->acceptedProcedures()
                ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
                ->pluck("doctor_procedures.procedure_id")->toArray();
                if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
                return false;
            });

            $allSchedules = $occupiedSchedules->concat($reservedSchedules);

            // Convertir los horarios ocupados y reservados a intervalos en minutos
            $occupiedIntervals = collect($allSchedules->map(function ($schedule) {
                return [
                    'start' => $this->timeToMinutes(date('H:i', strtotime($schedule->start))),
                    'end' => $this->timeToMinutes(date('H:i', strtotime($schedule->end))),
                ];
            }));

            $availableIntervals = [];
            $currentTime = $startMinutes;

            // Verifica los intervalos disponibles dentro del horario del doctor.
            while ($currentTime + $durationInMinutes <= $endMinutes) {
                // Verifica si el intervalo actual está ocupado
                $isOccupied = $occupiedIntervals->contains(function ($interval) use ($currentTime, $durationInMinutes) {
                    return $currentTime < $interval['end'] && ($currentTime + $durationInMinutes) > $interval['start'];
                });

                if (!$isOccupied) {
                    // Agrega intervalo disponible
                    $availableIntervals[] = [
                        'schedule_time' => "{$this->minutesToTime($currentTime)} - {$this->minutesToTime($currentTime + $durationInMinutes)}",
                        'schedule_date_time' => "{$date} {$this->minutesToTime($currentTime)}",
                        'start' => date('H:i', strtotime($this->minutesToTime($currentTime))),
                        'type_programming_code' => $typeProgramming->code,
                        'type_programming_duration' => Helpers::multiplyDuration($typeProgramming->duration, $proceduresToCount)
                    ];
                    $currentTime += $durationInMinutes;
                }  else {
                    $occupiedIntervalEnd = $occupiedIntervals->filter(function ($interval) use ($currentTime, $durationInMinutes) {
                        return $currentTime < $interval['end'] && ($currentTime + $durationInMinutes) > $interval['start'];
                    })->first()['end'];

                    $currentTime = $occupiedIntervalEnd;
                }
            }

            return $this->successResponse($availableIntervals);
        } catch (\Throwable $e) {
            Log::error('Error al obtener las agendas disponibles: ' . $e->getMessage(), [
                'doctor_procedure_id' => $doctor_schedule_id,
                'type_programming_id' => $type_programming_id,
                'trace' => $e->getTraceAsString(),
            ]);

            return $this->errorResponse('Ocurrió un error al obtener las agendas disponibles. Intenta de nuevo más tarde.', 500);
        }
    }


    // Convertir tiempo en formato "HH:MM" a minutos
    private function timeToMinutes($time)
    {
        list($hours, $minutes) = explode(':', $time);
        return ($hours * 60) + $minutes;
    }

    // Convertir minutos a formato "HH:MM:SS"
    private function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $minutes = $minutes % 60;
        return sprintf('%02d:%02d:00', $hours, $minutes);
    }



    public function doctorScheduleByCodeDoctor($code_doctor)
    {
        try {
            $today = date('Y-m-d');
            $doctor=Doctor::where('code', $code_doctor)->first();
            $schedules = DoctorSchedule::where('doctor_id', $doctor->id)
                                        ->where('date','>=',$today)
                                        ->get();

            foreach ($schedules as $schedule) {
                $schedule->dateStart = $schedule->date ." ". $schedule->data['start'];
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
    public function doctorScheduleBySpecialityDoctor($speciality_id,$doctor_id)
    {
        try {
            return $this->successResponse(DoctorSchedule::where('speciality_id', $speciality_id)->where('doctor_id', $doctor_id)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function blockSchedules(Request $request){

        $dateStart= date_format(date_create($request->dateStart), 'Y-m-d');
        $dateEnd= date_format(date_create($request->dateEnd), 'Y-m-d');
        $hourStart =  date("H:i", strtotime($request->hourStart));
        $hourEnd =  date("H:i", strtotime($request->hourEnd));

        $temporalSchedules = TemporalSchedule::where('doctor_id','=',$request->doctorId)
                                            ->where('start','>=',date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
                                            ->where('start','<',date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
                                            ->get();

        if(sizeof($temporalSchedules)==0){
            return $this->errorResponse("No se encontraron agendas para bloquear en el rango: ".$dateStart."-".$dateEnd." ".$request->hourStart."-".$request->hourEnd, 413);
        }

        $temporalSchedulesAvailables = $temporalSchedules->where('state',11);

        foreach ($temporalSchedules as $temporal) {
            $temporal->state = 14;
            $temporal->save();
        }

        $History = HistoryCancelSchedule::create([
            'doctor_id'          => $request->doctorId,
            'action'             => 'Bloqueo',
            'start_date'         => $dateStart.' '.$request->hourStart,
            'end_date'           => $dateEnd.' '.$request->hourEnd,
            'user_id'            => $request->user_id,
            'state_id'            => 14
        ]);

        $temporalSchedulesBusy = $temporalSchedules->whereIn('state',[12,13,58]);

        $data = [
            "temporalSchedulesAvailables" => $temporalSchedulesAvailables,
            "temporalSchedulesBusy" => $temporalSchedulesBusy
        ];
        return $this->successResponse($data,200);
    }

    public function unlockSchedules(Request $request){
        $dateStart= date_format(date_create($request->dateStart), 'Y-m-d');
        $dateEnd= date_format(date_create($request->dateEnd), 'Y-m-d');
        $hourStart =  date("H:i", strtotime($request->hourStart));
        $hourEnd =  date("H:i", strtotime($request->hourEnd));

        $temporalSchedules = TemporalSchedule::where('doctor_id','=',$request->doctorId)
                                            ->where('start','>=',date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
                                            ->where('start','<',date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
                                            ->where('state',14)
                                            ->get();

        $temporalSchedulesSelecteds = TemporalSchedule::where('doctor_id','=',$request->doctorId)
                                                        ->where('start','>=',date('Y-m-d H:i:s', strtotime("$dateStart $hourStart")))
                                                        ->where('start','<',date('Y-m-d H:i:s', strtotime("$dateEnd $hourEnd")))
                                                        ->where('state',12)
                                                        ->whereNull('client_id')
                                                        ->get();

        $temporalSchedules = $temporalSchedules->concat($temporalSchedulesSelecteds);

        if(sizeof($temporalSchedules)==0){
            return $this->errorResponse("No se encontraron agendas para desbloquear en el rango: ".$dateStart."-".$dateEnd." ".$request->hourStart."-".$request->hourEnd, 413);
        }

        $temporalSchedulesAvailables = $temporalSchedules->where('state',14);

        foreach ($temporalSchedules as $temporal) {
            $temporal->state = 11;
            $temporal->save();
        }

        // $temporalSchedulesBusy = $temporalSchedules->whereIn('state',[12,13,58]);
        $History = HistoryCancelSchedule::create([
            'doctor_id'          => $request->doctorId,
            'action'             => 'Desbloqueo',
            'start_date'         => $dateStart.' '.$request->hourStart,
            'end_date'           => $dateEnd.' '.$request->hourEnd,
            'user_id'            => $request->user_id,
            'state_id'            => 11
        ]);

        $data = [
            "temporalSchedulesAvailables" => $temporalSchedulesAvailables,
            "temporalSchedulesBusy" => ''
        ];
        return $this->successResponse($data,200);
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
            $response = $this->controller->paginateTwo($data['data'], $per_page, $page,[], $data['total_items']);

            return $this->successResponse($response);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN seeSchedulesByDoctor  DEL CONTROLADOR  DoctorScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DSC0002',$th->getMessage(),400);


        }
    }
}
