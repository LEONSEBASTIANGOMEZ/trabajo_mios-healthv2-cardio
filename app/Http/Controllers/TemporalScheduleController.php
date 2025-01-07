<?php

namespace App\Http\Controllers;

use DateTime;
use Exception;
use Carbon\Carbon;
use App\Models\Client;
use App\Models\Doctor;
use App\Models\History;
use App\Models\Campaign;
use App\Models\Schedule;
use App\Models\Procedure;
use Illuminate\Http\Request;
use App\Models\DoctorSchedule;
use Illuminate\Support\Facades\DB;



use App\Models\DoctorProcedure;
use App\Services\NominaService;
use App\Models\TemporalSchedule;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;
use App\Models\ConsultingroomProcedure;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Validator;
use function GuzzleHttp\Promise\exception_for;

use App\Http\Controllers\ParameterController;
use App\Models\Resource;
use App\utils\GlobalVariableUtil;
use DateInterval;

class TemporalScheduleController extends Controller
{

    private $notificationServices;
    private $nominaServices;

    public function __construct(NotificationService $notificationServices, NominaService $nominaServices,ParameterController $states)
    {
        $this->notificationServices = $notificationServices;
        $this->nominaServices = $nominaServices;
        $this->states = $states;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(TemporalSchedule::all());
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
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TemporalSchedule  $temporalSchedule
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (TemporalSchedule::find($id)) {
                $response = TemporalSchedule::find($id);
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
     *
     * @param  \App\Models\TemporalSchedule  $temporalSchedule
     * @return \Illuminate\Http\Response
     */
    public function edit(TemporalSchedule $temporalSchedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TemporalSchedule  $temporalSchedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, TemporalSchedule $temporalSchedule)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TemporalSchedule  $temporalSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, $user)
    {
        try {
            $id_int = (int)$id;

            if (TemporalSchedule::find($id)) {
                $TemporalSchedule = TemporalSchedule::where('id', $id)
                    ->update([
                        'user_delete' => $user,
                    ]);

                $temporal_schedule = TemporalSchedule::find($id_int)->delete();
                return $this->successResponse($temporal_schedule, $id);
            } else {
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TemporalSchedule  $temporalSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroyRange(Request $request)
    {

        $rules = [
            'range_id' => 'required',
            'user_id'  => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $id_no_found = "";
                $cont_no_found = 0;
                foreach ($request->range_id  as $id_object) {
                    $id_int = (int)$id_object['id'];

                    if (TemporalSchedule::find($id_int)) {

                        $TemporalSchedule = TemporalSchedule::where('id', $id_int)
                            ->update([
                                'user_delete' => $request->user_id,
                            ]);

                        TemporalSchedule::find($id_int)->delete();
                    } else {
                        $cont_no_found++;
                        $id_no_found += ',' . $id_int;
                    }
                }
                if ($cont_no_found == 0) {
                    return $this->successResponse("Rango bloqueado satisfactoriamente", $request->range_id);
                } else {
                    return $this->successResponse("Los siguientes ids no fueron encontrados= " . $id_no_found, $request->range_id);
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }





    /**
     * Display the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/17
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\Response
     */
    public function maxDateAgendamiento($campaign)
    {
        //
        try {
            if (Campaign::find($campaign)) {
                date_default_timezone_set("America/Bogota");
                $maxDate = strtotime(TemporalSchedule::where('campaign_id', $campaign)->max('start'));
                $fechaActual = strtotime(date('Y-m-d'));

                if ($maxDate) {
                    return $this->successResponse(date('Y-m-d', $maxDate));
                } else {
                    return $this->successResponse('No existe ninguna programación aún.');
                }
            } else {
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            Log::info('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }



    /**
     * Método para almacenar reservas del agendamiento de citas 
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/14
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamiento(Request $request)
    {
        
        date_default_timezone_set("America/Bogota");
        
        $rules = [
            'client_id' => 'required',
            'doctor_id' => 'required|integer',
            'start_date' => 'required|date',
            'programming_type_id' => 'required',
            'speciality_id' => 'required',
            'procedure_id' => 'required',
            'consulting_room_id' => 'required'
        ];

        
        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {

                // Se obtiene la fecha de la cita que se solicito
                $start_date = $request->start_date;
                $fechaActual = date('Y-m-d');

                // Se realiza validación que la fecha de la cita no sea menor a la fecha actual
                if ($start_date < $fechaActual) {
                    return $this->errorResponse('Rango no permitido. La fecha de inicio es inferior a la fecha actual', 400);
                }

                $doctor_id = $request->doctor_id;
                $consulting_room_id = $request->consulting_room_id;
                $programming_type_id = $request->programming_type_id;    
                $client_id = $request->client_id;

                $state = $this->statusRequired('Cancelada');
                // Verificamos si hay citas disponibles en el rango de tiempo seleccionado
                $verification = TemporalSchedule::getTemporalSchedule($doctor_id, $consulting_room_id, $start_date, $programming_type_id, $client_id, $state['id']);
                
                if ($verification) {
                    $end_date = TemporalSchedule::calculateEndDate($start_date, $request->programming_type_id);
                    $newState = $this->statusRequired('Sin agendar');

                    $procedure_id = $request->procedure_id;
                    $speciality_id = $request->speciality_id;
                    $Procedure = Procedure::where('id',$procedure_id)->first();
                    $campaign_id = $Procedure->speciality_service->campaign_id;
                    $rrhh_id = session('rrhh_id');
                }else{
                    return $this->errorResponse('La agenda fue ocupada en el tiempo seleccionado.', 500);
                }
                
                TemporalSchedule::updateOrCreate([ "doctor_id"=> $doctor_id, "start"=> $start_date, "client_id" => $client_id ], [
                    "doctor_id"=> $doctor_id,
                    "start"=> $start_date,
                    "end"=> $end_date,
                    "state"=> $newState['id'],
                    "procedure_id"=> $procedure_id,
                    "speciality_id"=> $speciality_id,
                    "campaign_id"=> $campaign_id,
                    "consulting_room_id" => $consulting_room_id,
                    "client_id" => $client_id,
                    "rrhh_id" => $rrhh_id
                ]);

                return array(
                    'message' => "Registros insertados exitosamente " . $start_date,
                    'status => 200'
                );
                
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrió un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrió un error al intentar crear el recurso.'.$th, 500);
        }
    }

    /**
     * Display a listing of the resource
     * @author:  Yanelis Sardwoth Blanchar
     * Fecha creación:  2022/01/31
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamientoDoctor(Request $request)
    {
        $rules = [
            'doctor_id'         => 'required',
            'speciality_id'     => 'required',
            'consulting_room_id' => 'required',
            'start'        => 'required',
            'end'          => 'required',
            'day'               => 'required|date',
            'campaign_id'       => 'required'

        ];

        $validator = Validator::make($request->all(), $rules);

        // try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {

                date_default_timezone_set("America/Bogota");
                $start_date = strtotime($request->day . "+ 1 days");

                $end_date   = strtotime($request->day);


                $start_date = date("Y-m-d", $start_date);
                $start     = date("H:i", strtotime($request->start));
                $start     = strtotime($start);
                $end       = date("H:i", strtotime($request->end));
                $end       = strtotime($end);
                //$Doctor     = Doctor::where('id', $request->doctor_id)->get();
                //foreach ($Doctor as $value) {

                    while ($start < $end) {

                        $start      = date("H:i", $start);
                        $start_time = $start;
                        $start      = strtotime($start . "+ 5 minute");
                        $end_time   = date("H:i", $start);

                        $temporalSchedule = TemporalSchedule::where([
                            ['start', date('Y-m-d H:i:s', strtotime("$start_date $start_time"))],
                            ['doctor_id',  $request->doctor_id]
                        ])->get();

                        if (sizeof($temporalSchedule) == 0) {

                            TemporalSchedule::create([
                                "doctor_id"          =>  $request->doctor_id,
                                "state"              => 11,
                                "start"              => date('Y-m-d H:i:s', strtotime("$start_date $start_time")),
                                "end"                => date('Y-m-d H:i:s', strtotime("$start_date $end_time")),
                                "speciality_id"      => $request->speciality_id,
                                "campaign_id"        => $request->campaign_id,
                                "consulting_room_id" => $request->consulting_room_id
                            ]);
                        }
                    }
                //}



                return array(
                    'message' => "Registros insertados exitosamente",
                    'status => 200'
                );
            }
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        // }
    }


    /**
     * Display a listing of the resource
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/14
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamientoHours_old(Request $request)
    {
        $rules = [
            'procedure_id' => 'required',
            'date'         => 'required|date'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $filter = array();
                $procedure_id = $request->procedure_id;
                $Procedure = Procedure::find($procedure_id);
                $duration  = $Procedure->duration;
                $datetime_min       = strtotime(date('Y-m-d H:i:s'));
                $datetime_parameter = strtotime(date('Y-m-d H:i:s', strtotime("$request->date " . date("H:i:s"))));
                if ($datetime_min >= $datetime_parameter) {
                    $start_min = $datetime_min;
                } else {
                    $start_min = strtotime(date('Y-m-d H:i:s', strtotime("$request->date 00:00:00")));
                }
                $start_min = date("Y-m-d H:i:s", $start_min);
                $filter = [
                    ['start', '>=', $start_min],
                    ['state', 11],
                    ['speciality_id', $Procedure->speciality_id]
                ];
                if ($request->doctor_id != null) {
                    $filter[] = ['doctor_id', $request->doctor_id];
                }


                $TemporalSchedule = TemporalSchedule::where($filter)
                    ->whereDate('start', '<=', $request->date)
                    ->groupBy('start', 'doctor_id', 'speciality_id')
                    ->select('start', 'doctor_id', 'speciality_id')
                    ->get();

                $response = array();

                foreach ($TemporalSchedule as $value) {
                    $datetime_max = date('Y-m-d H:i:s', strtotime($value['start'] . "+ $duration minute"));
                    $consulta = TemporalSchedule::where([
                        ["doctor_id", $value['doctor_id']],
                        ['start', '>=', $value['start']],
                        ['start', '<', $datetime_max],
                        ['state', 11],
                        ['speciality_id', $value['speciality_id']]
                    ])
                        ->groupBy('start')
                        ->select('start')
                        ->get();
                    if (($duration / 5) == sizeof($consulta)) {
                        $consulta1 = TemporalSchedule::where([
                            ["doctor_id", $value['doctor_id']],
                            ['start', '=', $value['start']],
                            ['state', 11],
                            ['speciality_id', $value['speciality_id']]
                        ])
                            ->groupBy('id', 'start')
                            ->select('id', 'start')
                            ->get();
                        $response[] =  ['id' => $consulta1[0]['id'], 'times' => date('H:i:s', strtotime($consulta1[0]['start']))];
                    }
                }
                return $response;
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }


    /**
     * Display a listing of the resource
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/14
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamientoHours(Request $request)
    {
        $rules = [
            'procedure_id' => 'required',
            'date'         => 'required|date'
        ];

        $validator = Validator::make($request->all(), $rules);

        // try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $filter = array();
                $procedure_id = $request->procedure_id;
                $Procedure = Procedure::find($procedure_id);
                $duration  = $Procedure->duration;
                $datetime_min       = strtotime(date('Y-m-d H:i:s'));
                $datetime_parameter = strtotime(date('Y-m-d H:i:s', strtotime("$request->date " . date("H:i:s"))));
                $doctorsId = DoctorProcedure::where('procedure_id',$Procedure->id)->get()->pluck('doctor_id');
                $consultingRoomsId = ConsultingroomProcedure::where('procedure_id',$Procedure->id)->get()->pluck('consultingRoom_id');
                if ($datetime_min >= $datetime_parameter) {
                    $start_min = $datetime_min;
                } else {
                    $start_min = strtotime(date('Y-m-d H:i:s', strtotime("$request->date 00:00:00")));
                }
                $start_min = date("Y-m-d H:i:s", $start_min);
                $filter = [
                    ['start', '>=', $start_min],
                    ['state', 11],
                    ['campaign_id', $Procedure->speciality_service->campaign_id]
                ];
                if ($request->doctor_id != null) {
                    $filter[] = ['doctor_id', $request->doctor_id];
                }


                $TemporalSchedule = TemporalSchedule::where($filter)
                    ->whereIn('consulting_room_id',$consultingRoomsId)
                    ->whereIn('doctor_id',$doctorsId)
                    ->whereDate('start', '<=', $request->date)
                    ->groupBy('start', 'doctor_id', 'speciality_id')
                    ->select('start', 'doctor_id', 'speciality_id')
                    ->get();

                $response = array();
                foreach ($TemporalSchedule as $value) {
                    if (($request->doctor && $request->doctor_id==$value['doctor_id']) || !$request->doctor){
                        $datetime_max = date('Y-m-d H:i:s', strtotime($value['start'] . "+ $duration minute"));
                        $consulta = TemporalSchedule::where([
                            ["doctor_id", $value['doctor_id']],
                            ['start', '>=', $value['start']],
                            ['start', '<', $datetime_max],
                            ['state', 11],
                            ['speciality_id', $value['speciality_id']]
                        ])
                            ->groupBy('start')
                            ->select('start')
                            ->get();
                        if (($duration / 5) == sizeof($consulta)) {
                            $consulta1 = TemporalSchedule::where([
                                ["doctor_id", $value['doctor_id']],
                                ['start', '=', $value['start']],
                                ['state', 11],
                                ['speciality_id', $value['speciality_id']]
                            ])
                                ->groupBy('id', 'start')
                                ->select('id', 'start')
                                ->get();

                            $response[] =  ['id' => $consulta1[0]['id'], 'times' => date('H:i:s', strtotime($consulta1[0]['start'])), 'doctor' => $value->doctor->first_name.' '.$value->doctor->last_name];
                        }

                    }
                }
                // return $response;
                $validos = [];
                foreach ($response as $key => $value) {
                    if($key == 0){
                        array_push($validos,$value);
                    }else{
                        if(strtotime($value['times']) < strtotime($validos[$key-1]['times'] . "+ $duration minute")){
                            array_push($validos,$validos[$key-1]);
                            unset($response[$key]);
                        }else{
                            array_push($validos,$value);
                        }
                    }
                }
                return array_values($response);
            }
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        // }
    }



    /**
     * Display a listing of the resource
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/14
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamientoHoursDoctor(Request $request)
    {
        $rules = [
            'doctor_id' => 'required',
            'date'         => 'required|date'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {

                $datetime_min       = strtotime(date('Y-m-d H:i:s'));
                $datetime_parameter = strtotime(date('Y-m-d H:i:s', strtotime("$request->date " . date("H:i:s"))));
                if ($datetime_min >= $datetime_parameter) {
                    $start_min = $datetime_min;
                } else {
                    $start_min = strtotime(date('Y-m-d H:i:s', strtotime("$request->date 00:00:00")));
                }
                $start_min = strtotime(date('Y-m-d H:i:s', strtotime("$request->date 00:00:00")));
                $start_max = strtotime(date('Y-m-d H:i:s', strtotime("$request->date 23:59:59")));
                $start_min = date("Y-m-d H:i:s", $start_min);
                $start_max = date("Y-m-d H:i:s", $start_max);

                $filter = array();
                $filter = [
                    ['start', '>=', $start_min],
                    ['start', '<=', $start_max]
                ];

                $response = TemporalSchedule::where($filter)
                    ->where('doctor_id', $request->doctor_id)
                    ->groupBy('start', 'doctor_id', 'client_id', 'procedure_id', 'speciality_id', 'id', 'state', 'consulting_room_id')
                    ->select('start', 'doctor_id', 'client_id', 'procedure_id', 'speciality_id', 'id', 'state', 'consulting_room_id')
                    ->get();
                return $response;
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }



    /**
     * Display a listing of the resource
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/17
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @update by Angie Vargas
     * @update_at 2025/01/02
     */
    public function agendamientoRegister(Request $request)
    {

        $rules = [
            'client_id'            => 'required',
            'procedure_id'         => 'required',
            'consulting_room_id'   => 'required',
            'doctor_id'            => 'required',
            'start_date'           => 'required',
            'programming_type_id'  => 'required',
            'email'                => 'required',
            'first_name'           => 'required',
            'last_name'            => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 403);
            } else {
                DB::beginTransaction();
                date_default_timezone_set("America/Bogota");
                $doctor_id = $request->doctor_id;
                $consulting_room_id = $request->consulting_room_id;
                $start_date = $request->start_date;
                $programming_type_id = $request->programming_type_id;
                $specialty_id = $request->specialty_id;
                $client_id = $request->client_id;
                $rrhh_id = session('rrhh_id');
                $procedure_id = $request->procedure_id;

                $state_cancelada  =  $this->statusRequired('Cancelada');
                $it_is_scheduled =  $this->statusRequired('Agendado');
                $validateSchedule = TemporalSchedule::getTemporalSchedule($doctor_id,$consulting_room_id,$start_date,$programming_type_id,$client_id,$state_cancelada['id']);
                $end_date = TemporalSchedule::calculateEndDate($start_date,$programming_type_id);

                if($validateSchedule == false){
                    return $this->errorResponse('La agenda fue ocupada en el tiempo de selección.', 400);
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
                    return $this->errorResponse('Ya tiene una cita asignada con el mismo doctor y mismo horario.', 400);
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
                $Schedule->entity = $request->entity ?? "";
                $Schedule->date_client = $request->date_client ? date('Y-m-d H:i:s', strtotime("$request->date_client")) : null;
                $Schedule->first_date = $request->first_date ? date('Y-m-d H:i:s', strtotime("$request->first_date")) : null;
                $Schedule->mode_id = $request->mode_id ?? null;
                $Schedule->meeting_type_id = $request->meeting_type_id ?? null;
                $Schedule->procedure_type_id = $request->procedure_type_id ?? null;
                $Schedule->programming_type_id = $request->programming_type_id ?? null;
                $Schedule->meeting_sub_type_id = $request->meeting_sub_type_id ?? null;
                $Schedule->observations = $request->observations ?? null;
                $Schedule->other_information = $request->other_information ?? null;
                $Schedule->rrhh_id = $rrhh_id;
                $Schedule->save();
             

                /**Crea un historico de la cita guardada */
                $History = History::create([
                    // 'client_id'         => $request->client_id,
                    'procedure_id'      => $procedure_id,
                    'doctor_id'         => $doctor_id,
                    'data'              => $Schedule,
                    'tipification_id'   => $request->motivo ?? 3,
                    'observation'       => $request->observations,
                    'user_id'           => $rrhh_id,
                    'state_id'          => $it_is_scheduled['id']
                ]);

                $procedureId = $request->procedure_id;
              
               
                $room_name = $Schedule->consulting_room->name;
                $campaign_name = $Schedule->consulting_room->campaign->name;
                $procedure_name = $Schedule->procedure->name;
                $path_preparation = $Procedure->path_preparation;
                $path_file_name = $Procedure->path_file_name;
                $dataClient = [
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name
                ];

                
                /**Email Notification Begin Code */
                $to = [];
                array_push($to, $request->email);
                $cc = [];
                $cco = [];
                $subject = 'Cita Agendada';
                $params = paramsEmail($dataClient,$campaign_id,$campaign_name,$room_name,$start_date,$procedure_name,$path_preparation,$path_file_name,$procedure_id);
                
               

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
                        $this->notificationServices->sendEmail($params['params'], $subject, $to, $cc, $cco, $params['document']);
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
                return $this->successResponse('La agenda se registro correctamente.', 200);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.'.$th, 500);
        }
    }

    public function selectTemporal(Request $request){
        $procedure_id         = $request['procedure_id'];
        $temporal_schedule_id = $request['temporal_schedule_id'];
        $user_id = $request['user_id'];

        $Procedure = Procedure::where('id',$procedure_id)->first();
        $duration  = $Procedure->duration;

        $TemporalScheduleBlockFirst = TemporalSchedule::where('id',$temporal_schedule_id)
                                            ->where('state', 11)
                                            ->first();

        if(!is_null($TemporalScheduleBlockFirst)){
            $start     = $TemporalScheduleBlockFirst->start;
            $end = new Carbon($TemporalScheduleBlockFirst->start);
            $end = $end->addMinutes($duration);

            $temporalScheduleBlocks = TemporalSchedule::where('doctor_id',$TemporalScheduleBlockFirst->doctor_id)
                                                ->where('start','>=',$start)
                                                ->where('start','<',$end)
                                                ->where('state', 11)
                                                ->where('consulting_room_id', $TemporalScheduleBlockFirst->consulting_room_id)
                                                ->get();

            if(count($temporalScheduleBlocks) == ($duration/5)){
                TemporalSchedule::whereIn('id', $temporalScheduleBlocks->pluck('id'))
                                ->update([
                                    'state' => 59,
                                    'client_id' => $user_id
                                ]);
            }else{
                return $this->errorResponse('La agenda fue ocupada en el tiempo de selección.', 500);
            }

        } else {
            return $this->errorResponse('La agenda fue ocupada en el tiempo de selección.', 500);
        }

        return $temporalScheduleBlocks;
    }

    public function releaseTemporal(Request $request){
        try {
            TemporalSchedule::whereIn('id', collect($request->temporals)->pluck('id'))
                ->where('client_id',$request->user_id)
                ->update([
                    'state' => 11
                ]);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.'.$th, 500);
        }
        return $this->successResponse('Se liberan los temporales.', 200);
    }

    /**
     * Buscando estado, de tal manera que se compranda mejor el código y las acciones realizadas
     */
    public function statusRequired($state,$filter = 'name')
    {
        //Lista de estados (confirmando que estado se esta utilizando)
        $state_list =  $this->states->byType([2,3]);
        $state_list = $state_list->original;
        $state_selected  = current($state_list->where($filter,$state)->toArray());

        return $state_selected;
    }
}
