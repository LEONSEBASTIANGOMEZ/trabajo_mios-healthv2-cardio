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
use App\utils\GlobalVariableUtil;  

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
     * Display a listing of the resource
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/14
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function agendamiento(Request $request)
    {
        $rules = [
            'campaign_id' => 'required',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {

                $maxDate = strtotime(TemporalSchedule::where('campaign_id', $request->campaign_id)->max('start'));
                $fechaActual = strtotime(date('Y-m-d'));
                if ($maxDate < $fechaActual) {
                    $maxDate = $fechaActual;
                }

                date_default_timezone_set("America/Bogota");
                $start_date = strtotime($request->start_date);
                $end_date   = strtotime($request->end_date);
                if ($start_date > $end_date) {
                    return $this->errorResponse('La fecha de inicio no puede ser mayor que la fecha final', 400);
                } else {
                    if ($start_date < $maxDate) {
                        return $this->errorResponse('Rango no permitido. La fecha de inicio es inferior a la última fecha programada o a la fecha actual', 400);
                    } else {
                        //$getHabilityDays = $this->nominaServices->getHabilityDays($request->start_date, $request->end_date);
                        $getHabilityDays =[];

                        $campaign_id = $request->campaign_id;
                        while ($start_date <= $end_date) {
                            $start_date = date("Y-m-d", $start_date);
                            $start_day  = date("N", strtotime($start_date));
                            $DoctorSchedule     = DoctorSchedule::where('data->day', $start_day)
                                ->join('consulting_rooms', function ($join) use ($campaign_id) {
                                    $join->on('doctor_schedules.consulting_room_id', '=', 'consulting_rooms.id')->where('consulting_rooms.campaign_id', '=', $campaign_id);
                                })->select('*', 'doctor_schedules.id')->get();
                            foreach ($DoctorSchedule as $value) {
                                $start     = date("H:i", strtotime($value->data['start']));
                                $start     = strtotime($start);
                                $end       = date("H:i", strtotime($value->data['end']));
                                $end       = strtotime($end);
                                while ($start < $end) {
                                    $start      = date("H:i", $start);
                                    $start_time = $start;
                                    $start      = strtotime($start . "+ 5 minute");
                                    $end_time   = date("H:i", $start);

                                    //if (in_array($start_date, $getHabilityDays['habilityDates'])) {

                                        TemporalSchedule::create([
                                            "doctor_id"=> $value->doctor_id,
                                            "state"=> 11,
                                            "start"=> date('Y-m-d H:i:s', strtotime("$start_date $start_time")),
                                            "end"=> date('Y-m-d H:i:s', strtotime("$start_date $end_time")),
                                            "speciality_id"=> $value->speciality_id,
                                            "campaign_id"=> $request->campaign_id,
                                            "consulting_room_id" => $value->consulting_room_id
                                        ]);
                                    //}
                                }
                            }
                            $start_date = strtotime($start_date . "+ 1 days");
                        }

                        return array(
                            'message' => "Registros insertados exitosamente" . $maxDate,
                            'status => 200'
                        );
                    }
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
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
                                "doctor_id"           =>  $request->doctor_id,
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
     */
    public function agendamientoRegister(Request $request)
    {
        $rules = [
            'temporal_schedule_id' => 'required',
            'client_id'            => 'required',
            'procedure_id'         => 'required',
            'user_id'              => 'required',
            'motivo'              => '',

        ];

        $validator = Validator::make($request->all(), $rules);

        // try {

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 403);
            } else {
                //Estados en uso
                $state_sin_agendar  =   $this->statusRequired('Sin agendar');
                $it_is_scheduled =  $this->statusRequired('Agendado');
                $occupied =  $this->statusRequired('Médico ocupado con otra cita');

                $dataClient = Client::find($request->client_id)->data;
                $entity = $dataClient['entity'];
                $procedure_id         = $request->procedure_id;
                $temporal_schedule_id = $request->temporal_schedule_id;

                $Procedure = Procedure::where('id',$procedure_id)->first();
                $duration  = $Procedure->duration;

                $TemporalSchedule = TemporalSchedule::where('id',$temporal_schedule_id)
                                                    ->where('state',$state_sin_agendar['id'])
                                                    ->first();

                $start = $TemporalSchedule->start;
                $end = new Carbon($TemporalSchedule->start);
                $end = $end->addMinutes($duration);

                $temporalScheduleRegister = TemporalSchedule::where('doctor_id',$TemporalSchedule->doctor_id)
                                                ->where('start','>=',$start)
                                                ->where('start','<',$end)
                                                ->where('state', $state_sin_agendar['id'])
                                                ->where('client_id', $request->user_id)
                                                ->where('consulting_room_id', $TemporalSchedule->consulting_room_id)
                                                ->get();


                if(count($temporalScheduleRegister)==$duration / 5){

                    TemporalSchedule::whereIn('id', $temporalScheduleRegister->pluck('id'))
                                ->update([
                                    'state'        => $it_is_scheduled['id'],
                                    'procedure_id' => $procedure_id,
                                    'client_id'    => $request->client_id,
                                ]);
                    foreach ($temporalScheduleRegister as $temporalRegister) {
                        $espacio= TemporalSchedule::find($temporalRegister->id);
                        TemporalSchedule::where('start', $espacio->start)
                                    ->where('doctor_id',$espacio->doctor_id)
                                    ->where('id','<>', $temporalRegister->id)
                                    ->update([
                                        'state'        => $occupied['id'],
                                        'schedule_id'  => $temporalRegister->id
                                    ]);
                    }
                }else{
                    return $this->errorResponse('La agenda fue ocupada en el tiempo de selección.', 403);
                }

                $Schedule = new Schedule();
                $Schedule->doctor_id = $TemporalSchedule->doctor_id;
                $Schedule->start = $TemporalSchedule->start;
                $Schedule->end = $end;
                $Schedule->state = $it_is_scheduled['id'];
                $Schedule->campaign_id = $Procedure->speciality_service->campaign_id;
                $Schedule->client_id = $request->client_id;
                $Schedule->procedure_id = $request->procedure_id;
                $Schedule->speciality_id = $Procedure->speciality_service->id;
                $Schedule->consulting_room_id = $TemporalSchedule->consulting_room_id;
                // $Schedule->sender = $request->remitente["id"];
                // $Schedule->prefered_doctor = $request->preferente["id"];
                $Schedule->entity = $entity;
                $Schedule->date_client = $request->date_client ? date('Y-m-d H:i:s', strtotime("$request->date_client")) : null;
                $Schedule->first_date = $request->first_date ? date('Y-m-d H:i:s', strtotime("$request->first_date")) : null;
                $Schedule->save();

                //Enviando bandera de acuerdo a la acción que se este realizando
                if(empty($request->flag) || $request->flag ==  $it_is_scheduled['id']){
                    $state_history =  $it_is_scheduled;
                }else {
                    $state_history =  $this->statusRequired($request->flag,'id');
                }

                $History = History::create([
                    'client_id'         => $request->client_id,
                    'procedure_id'      => $request->procedure_id,
                    'doctor_id'         => $TemporalSchedule->doctor_id,
                    'data'              => $Schedule,
                    'tipification_id'   => $request->motivo ?? 3,
                    'observation'       => $request->observation,
                    'user_id'           => $request->user_id,
                    'state_id'          => $state_history['id']
                    ]);

                /*Se marcan como agendado los espacios necesarios para la cita dependiendo de su duración   */
                TemporalSchedule::whereIn('id', $temporalScheduleRegister->pluck('id'))
                                ->update([
                                    'schedule_id'  => $Schedule->id
                                ]);

                /*Variables utilizadas para obtener la informacion necesaria para el correo electronico y el sms*/

                $procedureId = $request->procedure_id;
                $temporalScheduleMail = TemporalSchedule::find($temporal_schedule_id);
                $now = new \DateTime();

                /**Email Notification Begin Code */
                $to = [];
                array_push($to, $dataClient['email']);
                $cc = [];
                $cco = [];
                $subject = 'Cita Agendada';
                $textTime = $temporalScheduleMail->consulting_room->campaign->id == 2 ? '<br>Favor llegar 30 minutos antes de la hora' : '';
                $params = '<div><p>Bogotá, ' . $now->format('d-m-Y') . ' </p><br><p>Señor(a)<br><br><b>' . $dataClient['first_name'] . ' ' . $dataClient['last_name'] . '</b><br><br>Reciba un cordial saludo, la presente es con el fin de remitir la preparación para su cita de ' . $temporalScheduleMail->procedure->name . ' agendada para el día ' . $temporalScheduleMail->start . ', procedimiento que se efectuará en la dirección ' . $temporalScheduleMail->consulting_room->address . ' ' . $temporalScheduleMail->consulting_room->name . '.<br><br>Los pacientes que presenten alguna de estas condiciones deben venir con un acompañante adulto durante su atención.<ul><li>Paciente con algún dispositivo para caminar (bastón, muletas,caminador,silla de ruedas).</li><li>Paciente menor de 5 años y mayor de 65 años.</li><li>Paciente con limitación física.</li><li>Mujeres en último trimestre de gestación</li></ul><br>'. $textTime;

                $params1 = '<br><br>Por favor tener en cuenta las indicaciones que se encuentran en el PDF anexo al correo.';
                $params2 = '<br><br>Gracias por elegirnos.<br>' . $temporalScheduleMail->consulting_room->campaign->name.'</p></div>';

                $paramsTeleConsulta = '<div><p>Bogotá, ' . $now->format('d-m-Y') . ' </p><br><p>Señor(a)<br><br><b>' . $dataClient['first_name'] . ' ' . $dataClient['last_name'] . '</b><br><br>Reciba un cordial saludo, la presente es con el fin de remitir la preparación para su cita de ' . $temporalScheduleMail->procedure->name . ' agendada para el día ' . $temporalScheduleMail->start . ', procedimiento que se efectuará por Teleconsulta'. '.<br><br>Los pacientes que presenten alguna de estas condiciones deben venir con un acompañante adulto durante su atención.<ul><li>Paciente con algún dispositivo para caminar (bastón, muletas,caminador,silla de ruedas).</li><li>Paciente menor de 5 años y mayor de 65 años.</li><li>Paciente con limitación física.</li><li>Mujeres en último trimestre de gestación</li></ul><br>';

                $paramsTeleConsulta1 = '<br><br>Por favor tener en cuenta las indicaciones que se encuentran en el PDF anexo al correo.';
                $paramsTeleConsulta2 = '<br><br>Gracias por elegirnos.<br>' . $temporalScheduleMail->consulting_room->campaign->name.'</p></div>';

                if ($Procedure->path_preparation!=  null) {
                    $document[] = ['file' => Storage::get($Procedure->path_preparation), 'name' => $Procedure->path_file_name];
                    if($temporalScheduleMail->procedure_id == GlobalVariableUtil::TELECONSULTA){
                        $params = '';
                        $params = $paramsTeleConsulta.$paramsTeleConsulta1.$paramsTeleConsulta2;
                    } else {
                        $params = $params.$params1.$params2;
                    }
                }else {
                    $document[] = [];
                    if($temporalScheduleMail->procedure_id == GlobalVariableUtil::TELECONSULTA){
                        $params = '';
                        $params = $paramsTeleConsulta.$paramsTeleConsulta1.$paramsTeleConsulta2;
                    } else {
                        $params = $params.$params2;
                    }
                }

                /**Sms Notification Begin Code*/
                switch ($temporalScheduleMail->consulting_room->campaign->id) {
                    case 1:
                        if($temporalScheduleMail->speciality_service->id == 10){
                            break;
                        }
                        if($temporalScheduleMail->consulting_room->location == null){
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }else{
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }
                        // if($temporalScheduleMail->speciality_service->id == 5 || $temporalScheduleMail->speciality_service->id == 9){
                        //     $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country sede  Office Park '.$temporalScheduleMail->consulting_room->address.' se programo el' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        // }else{
                        //     $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica del Country '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        // }
                        break;
                    case 2:
                        if($temporalScheduleMail->procedure_id == GlobalVariableUtil::TELECONSULTA){
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina se Programo por Teleconsulta '. $temporalScheduleMail->start;
                        }else if($temporalScheduleMail->consulting_room->location == null){
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 30 minutos antes de la hora';
                        }else{
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en Clinica la Colina sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 30 minutos antes de la hora';
                        }
                        break;
                    case 3:
                        if($temporalScheduleMail->consulting_room->location == null){
                        $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en consultorios Office Park '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }else{
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en consultorios Office Park sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }
                        break;
                    default:
                        if($temporalScheduleMail->consulting_room->location == null){
                        $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }else{
                            $bodySms = 'Sr(a) ' . $dataClient['last_name'] . ' su cita en sede '.$temporalScheduleMail->consulting_room->location.' '.$temporalScheduleMail->consulting_room->address.' se programo el ' . $temporalScheduleMail->start . '.Favor llegar 20 minutos antes';
                        }
                        break;
                }
                // $bodySms = 'Sr(a) ' . $dataClient['first_name'] . ' ' . $dataClient['last_name'] . ' programo con ' . $temporalScheduleMail->consulting_room->campaign->name . ' una cita de ' . $temporalScheduleMail->procedure->name . ' el ' . $temporalScheduleMail->start . '.Info 5300470, Favor Debe llegar 20 minutos de anticipación';
                $toSms = [];
                array_push($toSms, $dataClient['mobile1']);
                // array_push($toSms, $dataClient['mobile2']);

                try {
                    if($temporalScheduleMail->speciality_service->id != 10){
                        $this->notificationServices->sendEmail($params, $subject, $to, $cc, $cco, $document);
                    }
                } catch (\Throwable $th) {
                    Log::error('Ocurrio un error al intentar enviar el email: ' . $th);
                }

                try {
                    if($temporalScheduleMail->speciality_service->id != 10){
                        $this->notificationServices->sendSms($toSms, $bodySms, 1);
                    }
                } catch (\Throwable $th) {
                    Log::error('Ocurrio un error al intentar enviar el sms: ' . $th);
                }

                return array(
                    'message' => "Se agendo la cita exitosamente",
                    'status => 200'
                );
            }
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar crear el recurso.'.$th, 500);
        // }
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
