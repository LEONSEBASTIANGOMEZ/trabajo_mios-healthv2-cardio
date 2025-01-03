<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Doctor;
use App\Models\History;
use App\Models\Schedule;
use App\Models\Procedure;
use Illuminate\Http\Request;
use App\Models\DoctorProcedure;
use App\Models\TemporalSchedule;
use App\Models\SpecialityService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\ConfirmationsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ConsultingroomProcedure;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

use App\Http\Controllers\TemporalScheduleController;
use App\Services\CiuService;
use  App\Http\Controllers\Controller;
use App\Models\Parameter;
use App\Models\Tipification;

class ScheduleController extends Controller
{

    public function __construct(TemporalScheduleController $states,CiuService $ciuService,Controller $controller)
    {
        $this->states = $states;
        $this->ciuService = $ciuService;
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
            return $this->successResponse(Schedule::all());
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
        $rules = [
            'doctor_id'          => 'required',
            'start'              => 'required',
            'end'                => 'required',
            'state'              => 'required',
            'campaign_id'        => 'required',
            'client_id'          => 'required',
            'procedure_id'       => 'required',
            'consulting_room_id' => 'required',
            'speciality_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $data = Schedule::create($request->all());
                $response = $data;
                return $this->successResponse($response, $request->all());
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\Schedule  $Schedule
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {

            $response = Schedule::find($id);
            return $this->successResponse($response, $id);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\Schedule  $Schedule
     * @return \Illuminate\Http\Response
     */
    public function edit(Schedule $Schedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Schedule  $Schedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'                 => 'required',
            'doctor_id'          => 'required',
            'start'              => 'required',
            'end'                => 'required',
            'state'              => 'required',
            'client_id'          => 'required',
            'procedure_id'       => 'required',
            'consulting_room_id' => 'required',
            'speciality_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                Schedule::where('id', $request->id)->update($request->all());
                $response = Schedule::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\Schedule  $Schedule
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Schedule::find($id)) {

                Schedule::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Schedule::onlyTrashed()->find($id)) {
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
     * @param  \App\Models\Schedule $Schedule
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Schedule::onlyTrashed()->find($id)) {
                Schedule::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Schedule::find($id)) {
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
            return $this->successResponse(Schedule::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by client.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function scheduleByclient($client)
    {
        try {
            return $this->successResponse(Schedule::where('client_id', $client)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function confirmation(Request $request)
    {
        try {

            $state = $this->states->statusRequired('Confirmado'); //Reutilizando función de  TemporalScheduleController

            $update = Schedule::whereId($request->schedule_id)->withTrashed()->update(['state' => $state['id']]);

            $TemporalSchedule = TemporalSchedule::where('schedule_id', $request->schedule_id)->update(['state' => $state['id']]);

            $ScheduleHistory = Schedule::whereId($request->schedule_id)->first();
            //se realiza de nuevo la consulta por falla en  Method Illuminate\\Database\\Eloquent\\Collection::update does not exist
            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => $request->tipification_id ?? 1,
                'user_id'            => auth()->user()->rrhh_id ?? 1,
                'state_id'            => $state['id'],
                'observation'       => $request->observation,

            ]);
            return $this->successResponse('Confirmacion exitosa');
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN confirmation  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0004',$th->getMessage(),400);
        }
    }

    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function cancel(Request $request)
    {
        try {

            $TemporalSchedule = TemporalSchedule::where('schedule_id', $request->schedule_id)
            ->where('state','<>',14)
            ->update(['state' => 11, 'client_id' => null,  'schedule_id' => null]);  // 'procedure_id' => null,

           
            
            $ScheduleHistory  = Schedule::whereId($request->schedule_id)->withTrashed()->first();



            $state_cancel = $this->states->statusRequired('Cancelada'); //Reutilizando función de  TemporalScheduleController
            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => $request->tipification_id ?? 1,
                'user_id'            => auth()->user()->rrhh_id ?? 1,
                'state_id'            => $state_cancel['id'],
                'observation'       => $request->observation,

            ]);

            $Schedule         = Schedule::where('id', $request->schedule_id)->update(['state' => $state_cancel['id']]);
            return $this->successResponse('Cancelacion exitosa');
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN cancel  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0005',$th->getMessage(),400);
        }
    }


    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function cancelAndBlock(Request $request)
    {
        try {

            $tipification = Tipification::whereId($request->tipification_id)->first();
            $action = $tipification->action_object['name'];
            if ($action == 'Reagendar') {
                $state = $this->states->statusRequired('Reagendado y bloqueado'); //Reutilizando función de  TemporalScheduleController
            }else {
                $state = $this->states->statusRequired('Cancelada y Bloqueada'); //Reutilizando función de  TemporalScheduleController
            }
            $TemporalSchedule = TemporalSchedule::where('schedule_id', $request->schedule_id)
            ->update(['state' => $state['id']]);


            $ScheduleHistory  = Schedule::whereId($request->schedule_id)->withTrashed()->first();

            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => $request->tipification_id,
                'user_id'            => $request->agent,
                'state_id'            => $state['id'],
                'observation'       => $request->observation,
            ]);

            $Schedule         = Schedule::where('id', $request->schedule_id)->update(['state' => $state['id']]);

            return $this->successResponse("Cancelacion exitosa");
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN cancelAndBlock  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0003',$th->getMessage(),400);
        }
    }


    /**
     * Display a listing of the resource by procedure groupByDay.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/20
     * @return \Illuminate\Http\Response
     */
    public function scheduleByprocedureGroupByDay(Request $request)
    {

        $rules = [
            'procedure_id' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $request['procedure_id'] = $request->procedure_id;
                if ($request->doctor_id != null) {
                    $request['doctor_id'] = $request->doctor_id;
                }
                $TemporalSchedule = TemporalSchedule::selectRaw('DATE(start) as start')
                    ->groupBy(DB::raw('DATE(start)'))
                    ->get();
                $response = array();
                foreach ($TemporalSchedule as $value) {
                    $request['timestamp'] = date('Y-m-d H:i:s', strtotime("$value->start 00:00:00"));
                    $times = GetScheduleAvailableByDay($request);
                    $quantity = sizeof($times);
                    $doctor = $value->doctor->first_name.' '.$value->doctor->last_name;
                    $response[] = ['date' => $value->start, 'times' => $times, 'quantity' => $quantity, 'doctor' => $doctor];
                }
                return $response;
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    public function printScheduleByprocedureGroupByDay(Request $request)
    {

        $rules = [
            'procedure_id' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        // try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $request['procedure_id'] = $request->procedure_id;

                $procedure = Procedure::where('id',$request->procedure_id)->first();

                $filter = [
                    ['start', '>=', date('Y-m-d H:i:s')],
                    ['state', 11],
                    ['campaign_id', $procedure->speciality_service->campaign_id]
                ];

                if ($request->doctor_id != null) {
                    $request['doctor_id'] = $request->doctor_id;
                    $filter[] = ['doctor_id', $request['doctor_id']];
                }
                $doctorsId = DoctorProcedure::where('procedure_id',$request->procedure_id)->get()->pluck('doctor_id');
                $consultingRoomsId = ConsultingroomProcedure::where('procedure_id',$request->procedure_id)->get()->pluck('consultingRoom_id');
                $TemporalSchedule = TemporalSchedule::selectRaw('DATE(start) as start')
                    ->where($filter)
                    ->whereIn('doctor_id',$doctorsId)
                    ->whereIn('consulting_room_id',$consultingRoomsId)
                    ->groupBy(DB::raw('DATE(start)'))
                    ->take(60)
                    ->get();

                // $response = array();
                // foreach ($TemporalSchedule as $value) {
                //     $request['timestamp'] = date('Y-m-d H:i:s', strtotime("$value->start 00:00:00"));
                //     $times = GetScheduleAvailableByDay($request);
                //     $quantity = sizeof($times);
                //     if($quantity != 0){
                //         $response[] = ['date' => $value->start, 'times' => $times, 'quantity' => $quantity];
                //     }
                // }
                return $TemporalSchedule;
            }
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        // }
    }


    /**
     * Display a listing of the resourcenext schedule by procedure.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/21
     * @return \Illuminate\Http\Response
     */
    public function nextScheduleByprocedure(Request $request)
    {
        $rules = [
            'procedure_id' => 'required',
            'quantity'     => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                if ($request->doctor_id != null) {
                    $request['doctor_id'] = $request->doctor_id;
                }
                $date                  = strtotime(date('Y-m-d'));
                $timestamp             = date('Y-m-d H:i:s');
                $request['timestamp']  = $timestamp;
                $timestamp             = strtotime($timestamp);
                $maxDateAvailable      = TemporalSchedule::where('state', 11)->max(DB::raw('DATE(start)'));
                $maxDateAvailable      = strtotime($maxDateAvailable);
                $response              = array();
                while ($date <= $maxDateAvailable) {
                    $times = GetScheduleAvailableByDay($request);
                    $speciality_id = Procedure::where('id', $request['procedure_id'])->first()->speciality_id;

                    foreach ($times as $value) {
                        if ($request->doctor_id != null) {

                            $id = TemporalSchedule::where('speciality_id', $speciality_id)
                                ->where('state', 11)
                                ->where('doctor_id', $request['doctor_id'])
                                ->where('start', date('Y-m-d', $date) . " " . $value)
                                ->first();
                        } else {
                            $id = TemporalSchedule::where('speciality_id', $speciality_id)
                                ->where('state', 11)
                                ->where('start', date('Y-m-d', $date) . " " . $value)
                                ->first();
                        }


                        $response[] = ['id' => $id->id, 'date' =>  date('Y-m-d', $date), "times" => $value];
                        if (sizeof($response) == $request->quantity) {
                            return $response;
                        }
                    }
                    $date                 = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s', $date) . "+ 1 days"));
                    $request['timestamp'] = $date;
                    $date                 = strtotime($date);
                }
                return $response;
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    public function printNextScheduleByprocedure(Request $request)
    {
        $rules = [
            'procedure_id' => 'required',
            'quantity'     => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        // try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                if ($request->doctor_id != null) {
                    $request['doctor_id'] = $request->doctor_id;
                }
                $date                  = strtotime(date('Y-m-d'));
                $timestamp             = date('Y-m-d H:i:s');
                $request['timestamp']  = $timestamp;
                $timestamp             = strtotime($timestamp);
                $maxDateAvailable      = TemporalSchedule::where('state', 11)->max(DB::raw('DATE(start)'));
                $maxDateAvailable      = strtotime($maxDateAvailable);
                $response              = array();
                $procedure = Procedure::where('id', $request['procedure_id'])->first();
                $duration  = $procedure->duration;
                $speciality_id = $procedure->speciality_id;
                $campaign_id = $procedure->speciality_service->campaign_id;
                $doctorsId = DoctorProcedure::where('procedure_id',$procedure->id)->get()->pluck('doctor_id');
                $consultingRoomsId = ConsultingroomProcedure::where('procedure_id',$procedure->id)->get()->pluck('consultingRoom_id');
                $validos = [];
                while ($date <= $maxDateAvailable) {
                    $times = GetScheduleAvailableByDay($request);
                    foreach ($times as $key=>$value) {
                        if ($request->doctor_id != null) {
                            $id = TemporalSchedule::where('campaign_id', $campaign_id)
                            ->whereIn('consulting_room_id',$consultingRoomsId)
                            ->where('state', 11)
                            ->where('doctor_id', $request['doctor_id'])
                            ->where('start', date('Y-m-d', $date) . " " . $value)
                            ->first();
                        } else {
                            $id = TemporalSchedule::where('campaign_id', $campaign_id)
                            ->whereIn('doctor_id',$doctorsId)
                            ->whereIn('consulting_room_id',$consultingRoomsId)
                            ->where('state', 11)
                            ->where('start', date('Y-m-d', $date) . " " . $value)
                            ->first();
                        }
                        if($key == 0){
                            $doctor = "";
                            $doctor = Doctor::find($id['doctor_id']);
                            $response[] = ['id' => $id->id, 'date' =>  date('Y-m-d', $date), "times" => $value, "doctor" => ($doctor["first_name"]." ".$doctor["last_name"])?? ""];
                            array_push($validos,$value);
                        }else{
                            if(strtotime($value) < strtotime($validos[$key-1] . "+ $duration minute")){
                                array_push($validos,$validos[$key-1]);
                            }else{
                                $doctor = "";
                                $doctor = Doctor::find($id['doctor_id']);
                                array_push($validos,$value);
                                $response[] = ['id' => $id->id, 'date' =>  date('Y-m-d', $date), "times" => $value, "doctor" => ($doctor["first_name"]." ".$doctor["last_name"])?? ""];
                            }
                        }

                        // $response[] = ['id' => $id->id, 'date' =>  date('Y-m-d', $date), "times" => $value];
                        if (sizeof($response) == $request->quantity) {
                            return $response;
                        }
                    }
                    $date                 = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s', $date) . "+ 1 days"));
                    $request['timestamp'] = $date;
                    $date                 = strtotime($date);
                }
                return $response;
            }
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        // }
    }

    /**
     * Display a listing of the resource paginate by client.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/21
     * @return \Illuminate\Http\Response
     */
    public function scheduleCalendarByclient($client, $campaign)
    {
        try {

            return $this->successResponse(Schedule::where('client_id', (int)$client)->where('campaign_id', (int)$campaign)->where('state',12)->orderBy('start')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }





    /**
     * Display a listing of the resource paginate by client.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/21
     * @return \Illuminate\Http\Response
     */
    public function paginateScheduleByclient($per_page, $client, $campaign, $sort_field, $sort_order)
    {
        try {

            $specialities = SpecialityService::select('id')->where('campaign_id', (int)$campaign)->get();

            $procedures = Procedure::select('id')->whereIn("speciality_id", $specialities)->get();

            //return $this->successResponse(History::where('client_id', (int)$client)->where('data->state','!=',55)->whereIn('procedure_id', $procedures)->orderBy($sort_field, $sort_order)->paginate($per_page), $per_page);
            //return $this->successResponse(History::where('client_id', (int)$client)->where('data->state','!=',55)->whereIn('procedure_id', $procedures)->orderBy($sort_field, $sort_order)->paginate($per_page), $per_page);
            return $this->successResponse(History::where('client_id', (int)$client)->where('data->state','!=',55)->whereIn('procedure_id', $procedures)->orderBy($sort_field, $sort_order)->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by client.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/22
     * @return \Illuminate\Http\Response
     */
    public function scheduleByDoctor($doctor)
    {
        try {
            return $this->successResponse(Schedule::where([
                ['doctor_id', $doctor],
                ['state', 11]
            ])->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the schedule paginate by campaign,doctor and client.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/29
     * @return \Illuminate\Http\Response
     */
    public function paginateScheduleByclientAndCriterion($per_page, $criterion, $id, $client_identification)
    {
        try {
            $field = "";

            $client = null;
            $resp = Client::where('identification', $client_identification)->first();
            if ($resp) {
                $client = $resp['id'];
            }
            $field="";
            switch ($criterion) {
                case ("campaign"):
                    $field= 'campaign_id';
                    break;
                case ("speciality"):
                    $field= 'speciality_id';
                    break;
                case ("doctor"):
                    $field= 'doctor_id';
                    break;
            }
            if ($client_identification == 'null') {
                if($field == 'doctor_id') {
                    $datos = Schedule::where($field, $id)
                                        ->whereIn('state',[12,13,56])
                                        ->orderBy('start', 'desc')
                                        ->paginate($per_page);
                }else{
                    $datos = Schedule::where($field, $id)->orderBy('start', 'desc')->paginate($per_page);
                }
            } else {
                $datos = Schedule::where('client_id', $client)->where($field, $id)->orderBy('start', 'desc')->paginate($per_page);
            }


            return $this->successResponse($datos);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the schedule paginate by campaign,doctor and client.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/29
     * @return \Illuminate\Http\Response
     */
    public function scheduleByclientAndCriterion($criterion, $id)
    {
        try {

            switch ($criterion) {
                case ("campaign"):
                    $datos = Schedule::where('campaign_id', $id)->get();
                    break;
                case ("speciality"):
                    $datos = Schedule::where("speciality_id", $id)->get();
                    break;
                case ("doctor"):
                    $doctors = Doctor::select('id')->where("user_id", $id)->get();
                    $datos = Schedule::whereIn("doctor_id", $doctors)->get();
                    //$datos= "{'mensaje':'Voy por aquí'}";
                    break;
            }


            return $this->successResponse($datos);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }



    /**
     * Display a listing of the schedule paginate by campaign,doctor and client.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/29
     * @return \Illuminate\Http\Response
     */
    public function paginateScheduleByclientAndCampaignDoctor($per_page, $campaign, $doctor, $client)
    {
        try {
            if ($campaign == 'null') {
                $specialities = SpecialityService::get();
            } else {
                $specialities = SpecialityService::where('campaign_id', $campaign)->get();
            }


            $speciality_ids = [];
            foreach ($specialities as $key => $value) {
                $speciality_ids[] = $value->id;
            }
            $doctors = Doctor::where('user_id', $doctor)->get();
            $doctor_ids = [];
            foreach ($doctors as $key => $value) {
                $doctor_ids[] = $value->id;
            }

            $datos = array();
            switch ($campaign) {
                case ("null"):

                    if ($doctor == 'null') {
                        return array(
                            'message' => "La campaña es obligatoria",
                            'status => 201'
                        );
                    } else {
                        if ($client == 'null') {

                            $datos = Schedule::whereIn('speciality_id', $speciality_ids)->paginate($per_page);
                        } else {

                            $datos = Schedule::whereIn('speciality_id', $speciality_ids)->paginate($per_page);
                        }
                    }

                default:
                    if ($doctor == 'null') {
                        if ($client == 'null') {
                            $datos = Schedule::whereIn('speciality_id', $speciality_ids)->paginate($per_page);
                        } else {
                            $datos = Schedule::where('client_id', $client)->whereIn('speciality_id', $speciality_ids)->paginate($per_page);
                        }
                    } else {
                        if ($client == 'null') {
                            $datos = Schedule::whereIn('speciality_id', $speciality_ids)
                                ->whereIn('doctor_id', $doctor_ids)
                                ->paginate($per_page);
                        } else {
                            $datos = Schedule::where('client_id', $client)
                                ->whereIn('speciality_id', $speciality_ids)
                                ->whereIn('doctor_id', $doctor_ids)
                                ->paginate($per_page);
                        }
                    }
            }
            return $this->successResponse($datos);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function scheduleClientByDoctor($doctorId){
        return "TO DO";
    }

    public function paginateSchedule(Request $request)
    {
        $dateStart= date_format(date_create($request->dateStart), 'Y-m-d');
        $dateEnd= date_format(date_create($request->dateEnd), 'Y-m-d');
        $dateEnd = date('Y-m-d', strtotime($dateEnd . '+1 day'));

        if($request->document_number != null){
            $client = Client::where('identification',$request->document_number)->first();
            if($request->doctor_id != null){
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                                    ->where('doctor_id',$request->doctor_id)
                                    ->where('client_id',$client->id)
                                    ->whereIn('state',[12,13,14])
                                    ->whereBetween('start', [$dateStart, $dateEnd])
                                    ->orderBy('start')
                                    ->paginate($request->per_page);
            }else{
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                            ->whereIn('state',[12,13,14])
                            ->where('client_id',$client->id)
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->paginate($request->per_page);
            }
        }else{
            if($request->doctor_id != null){
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                                    ->where('doctor_id',$request->doctor_id)
                                    ->whereIn('state',[12,13,14])
                                    ->whereBetween('start', [$dateStart, $dateEnd])
                                    ->orderBy('start')
                                    ->paginate($request->per_page);
            }else{
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                            ->whereIn('state',[12,13,14])
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->paginate($request->per_page);
            }
        }

        return $this->successResponse($schedules,$request->per_page);
    }

    public function scheduleDownload(Request $request){
        $dateStart= date_format(date_create($request->date_start), 'Y-m-d');
        $dateEnd= date_format(date_create($request->date_end), 'Y-m-d');
        $dateEnd = date('Y-m-d', strtotime($dateEnd . '+1 day'));

        $states = [12,13,14,58];
        if ($request->tap == 'agendadas') {
            $states = [12,58];
        }

        if($request->number_id != ''){
            $client = Client::where('identification',$request->number_id)->first();
            if($request->doctor_id != ''){
                $schedules = Schedule::where('campaign_id',$request->medical_center_id)
                                    ->where('doctor_id',$request->doctor_id)
                                    ->where('client_id',$client->id)
                                    ->whereIn('state',$states)
                                    ->whereBetween('start', [$dateStart, $dateEnd])
                                    ->orderBy('start')
                                    ->get();
            }else{
                $schedules = Schedule::where('campaign_id',$request->medical_center_id)
                            ->whereIn('state',$states)
                            ->where('client_id',$client->id)
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->get();;
            }
        }else{
            if($request->doctor_id != ''){
                $schedules = Schedule::where('campaign_id',$request->medical_center_id)
                                    ->where('doctor_id',$request->doctor_id)
                                    ->whereIn('state',$states)
                                    ->whereBetween('start', [$dateStart, $dateEnd])
                                    ->orderBy('start')
                                    ->get();;
            }else{
                $schedules = Schedule::where('campaign_id',$request->medical_center_id)
                            ->whereIn('state',$states)
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->get();
            }
        }
        $rows = [];
        foreach ($schedules as $schedule) {
            $first_name  = isset($schedule->client->data['first_name']) ?  $schedule->client->data['first_name'] : '';
            $last_name  = isset($schedule->client->data['last_name']) ?  $schedule->client->data['last_name'] : '';


            $row['Identificacion'] = $schedule->client->identification;
            $row['Usuario'] =  $first_name. ' ' .$last_name;
            $row['Telefono'] = $schedule->client->data['mobile1'];
            $row['date'] = $schedule->start;
            $row['campaign'] = $schedule->campaign->name. ' / ' .$schedule->procedure->speciality_service->name;
            $row['procedure'] = $schedule->procedure->name;
            $row['medic'] = $schedule->doctor->first_name. ' ' .$schedule->doctor->last_name;
            $row['consulting_room'] = $schedule->consulting_room->name;
            $row['status'] = $schedule->state_object->name;
            array_push($rows, $row);
        }

        $titleHeaders = ['Identificacion', 'Usuario', 'Telefono', 'Fecha y hora de la cita', 'Centro médico / Especialidad', 'Examen', 'Doctor', 'Consultorio', 'Estado'];

        return Excel::download(new ConfirmationsExport($rows, $titleHeaders), 'AgendasPorConfirmar.xlsx');
    }

    /**  Agendamientos y citas del cliente
     * date 29/11/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?client_id=75434&page=1&per_page=10
     * @link http://127.0.0.1:8007/api/client_appointments?client_id=75434&page=1&per_page=10
     * @return \Illuminate\Http\Response |
     * @example {
        * "id_schedule": 96195,
        * "created_at": "2022-11-29T13:57:17.000000Z",
        * "specialty_name": "MATERNO FETAL",
        * "procedure_name": "AMNIOCENTESIS",
        * "doctor_name": "VIVIANA ANDREA CAMACHO MUÑOZ",
        * "appointment_date": "2022-11-30 07:45:00",
        * "adviser": "Lina Hueso",
        * "state": "Agendado",
        * "state_id": 12
        * }
     */
    public function clientAppointments(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            //Se crea una sola consulta para acelerar la busqueda
            $appointments = Schedule::join('clients', 'schedules.client_id', '=', 'clients.id')
            ->join('procedures', 'schedules.procedure_id', '=', 'procedures.id')
            ->join('doctors', 'schedules.doctor_id', '=', 'doctors.id')
            ->join('parameters', 'schedules.state', '=', 'parameters.id')
            ->join('speciality_services', 'schedules.speciality_id', '=', 'speciality_services.id')
            ->join('consulting_rooms', 'schedules.consulting_room_id', '=', 'consulting_rooms.id')
            ->join('histories', \DB::raw("json_extract(histories.data, '$.id')"),"=","schedules.id")
            ->join('tipifications', 'histories.tipification_id', '=', 'tipifications.id')
            ->where('schedules.client_id',$request->client_id)
            ->where('schedules.campaign_id',$request->campaign_id)
            ->withTrashed()
            ->orderBy('histories.id','DESC')
            ->get([
                'schedules.id AS id_schedule',
                'schedules.created_at AS created_at',
                'speciality_services.name AS specialty_name',
                'procedures.name AS procedure_name',
                'procedures.id AS procedure_id',
                \DB::raw("CONCAT(doctors.first_name,' ',doctors.last_name) AS  doctor_name"),
                'schedules.start AS appointment_date',
                'histories.user_id as adviser',
                'parameters.name as state',
                'parameters.id as state_id',
                'clients.id as client_id',
                'tipifications.name AS reason_name',
            ]);

            $info_adviser = $appointments->pluck('adviser')->unique()->toArray();
            \Log::info('REVISION clientAppointments  DEL CONTROLADOR  ScheduleController: $info_adviser');
            \Log::info( $info_adviser);
            $advisers = $this->ciuService->getMergeRrhhData($info_adviser); //Se utliliza el merge de ciu en caso futuro de necesitar otra información del agente

            $resp = $appointments->map(function($appointment) use($advisers)  {

                $rw_adviser = array_search($appointment->adviser, array_column($advisers,'rrhh_id')); //buscando al usuario que gestiono la cita del paciente
                \Log::info('REVISION clientAppointments  DEL CONTROLADOR  ScheduleController: $rw_adviser');
                \Log::error( $rw_adviser);


                $appointment->adviser = $advisers[$rw_adviser]->name ? $advisers[$rw_adviser]->name: 'No encontrado';

                //Mostrar o no iconos en el front de acuerdo al estado

                $appointment->reschedule = false;
                $appointment->cancel = false;
                $appointment->confirm = false;
                $appointment->cancel_and_block = false;
                $appointment->reschedule_and_block = false;

                if ($appointment->state == 'Agendado' || $appointment->state == 'Agendar' || $appointment->state == 'Reagendar' || $appointment->state == 'Reagendado' ) {
                    $appointment->reschedule = true;
                    $appointment->confirm = true;
                    $appointment->cancel = true;
                    $appointment->cancel_and_block = true;
                    $appointment->reschedule_and_block = true;
                }elseif ($appointment->state == 'Confirmado') {
                    $appointment->reschedule = true;
                    $appointment->cancel = true;
                    $appointment->cancel_and_block = true;
                    $appointment->reschedule_and_block = true;
                }
                $appointment = $appointment->toArray();
                $key_delete = array('campaign','doctor_sender','doctor','client','procedure','speciality_service','consulting_room','state_object');
                $info = $this->controller->deleteProtectedWith($appointment,  $key_delete );

                return $info;

                });

            $resp = $resp->toArray();
            $unique =  $this->controller->unique_multidim_array($resp,'id_schedule');

            //Paginador con Paginator crado en el controlador general en caso de tener errores con Eloquent
            $response = $this->controller->paginateTwo($unique, $per_page, $page);

            return $this->successResponse($response);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN clientAppointments  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0001',$th->getMessage(),400);

        }


    }

    /**  Nuevo tap front -> citas agendadas del cliente
     * date 01/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?doctor_id=14&procedure_id=158&number_id=1018511653&tap=cancelaciones&medical_center_id=1&speciality_id=1&consulting_room_id=1&date_start=2022-12-02 10:00:00&date_end=2022-12-02 11:00:00&reason_id=18
     * @link http://127.0.0.1:8007/api/schedules/medical_states?tap=cancelaciones
     * @return \Illuminate\Http\Response |
     * @example {
        *    "id": 96196,
        *    "patient": "Lina Fernanda Hueso Martínez",
        *    "id_number": "1018511653",
        *    "patient_phone": 3126017148,
        *    "appointment_date": "2022-11-30 10:50:00",
        *    "test": "ECOCARDIOGRAMA CORTOCIRCUITOS",
        *    "doctor_name": "CARDIOLOGO AM - PM",
        *    "doctor_id": 14,
        *    "living_room": "SALA CARDIOLOGIA",
        *    "state": "Reagendada",
        *    "reason_name": "Motivos Personales"
        *}
     */
    public function scheduledMedicalStates(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            switch ($request->tap) {
                case 'agendadas':
                    $state = Parameter::whereIn('name',['Agendado','Agendar'])->pluck('id');
                    break;
                case 'confirmaciones':
                    $state = Parameter::whereIn('name',['Confirmado','Confirmar'])->pluck('id');
                    break;
                case 'cancelaciones':
                    $state = Parameter::whereIn('name',['Cancelar','Cancelada y Bloqueada','Cancelada'])->pluck('id');
                    break;
                default:
                    $state = Parameter::all()->pluck('id');
                    break;
            }

            if ($request->tap != 'cancelaciones') {
                $response = Schedule::get_search_schedule($request,$state);
            }else{
                $response = Schedule::get_search_schedule_with_history($request,$state);
            }
            if (isset($response['data'])) {
                $resp = $response['data'];
                $total_items = $response['total_items'];
            }else {
                return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0002',$response,400);
            }

            //Paginador con Paginator crado en el controlador general en caso de tener errores con Eloquent ($items, $perPage = 5, $page = null, $options = [],$total_items = null)
            $data = $this->controller->paginateTwo($resp, $per_page, $page,[],$total_items);
            return $this->successResponse($data);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN scheduledMedicalStates  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0002',$th->getMessage(),400);


        }
    }

    private function filterInfoSchedule(Request $request){
        $isFilterDates = isset($request->date_start) && !is_null($request->date_start) && isset($request->date_end) && !is_null($request->date_end) ;
        return Schedule::when( $isFilterDates, function($query) use($request) {
            $date_start = Carbon::createFromFormat('Y-m-d', $request->date_start);
            $date_end = Carbon::createFromFormat('Y-m-d', $request->date_end);
            $query->whereBetween("start",[$date_start->format('Y-m-d').' 00:00:00', $date_end->format('Y-m-d').' 23:59:59']);
        })
        ->when( $request->medical_center_id , function( $query ) use ($request){
            $campaigns = explode(',', $request->medical_center_id);
            $query->whereIn("campaign_id" , $campaigns);
        } )
        ->when( $request->speciality_id , function( $query ) use ($request){
            $query->where("speciality_id" , $request->speciality_id);
        })
        ->when( $request->procedure_id , function( $query ) use ($request){
            $procedures = explode(',', $request->procedure_id);
            $query->whereIn("procedure_id" , $procedures);
        })
        ->when( $request->doctor_id , function( $query ) use ($request){
            $query->where("doctor_id" , $request->doctor_id);
        })
        ->when( $request->consulting_room_id , function( $query ) use ($request){
            $query->where("consulting_room_id" , $request->consulting_room_id);
        })
        ->when( $request->identificacion , function( $query ) use ($request){
            $query->whereHas('client', function ($query) use ($request){
                $query->where("identification" , $request->identificacion);
            });
        } )
        ;


    }

    /**  Portal publico, reporte de horarios de acuerdo a la campaña
     * date 01/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?medical_center_id=1&date_start=2022-06-14&date_end=2022-06-22&number_id=40008438
     * @link http://127.0.0.1:8007/api/public_portal/reports/info_schedule?medical_center_id=1&date_start=2022-06-14&date_end=2022-06-22
     */

    public function publicInfoSchedule(Request $request)
    {
        try {
            $schedule  = $this->filterInfoSchedule($request);
            return $schedule->paginate($request->per_page ? $request->per_page : 5);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN publicInfoSchedule  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0003',$th->getMessage(),400);

        }
    }
    
    /**  Portal publico, reporte de horarios de acuerdo a la campaña en excel
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?medical_center_id=1&date_start=2022-06-14&date_end=2022-06-22&number_id=40008438
     * @link http://127.0.0.1:8007/api/public_portal/reports/info_schedule?medical_center_id=1&date_start=2022-06-14&date_end=2022-06-22
     */

     public function publicInfoScheduleExcel(Request $request)
     {
         try {
             $schedule  = $this->filterInfoSchedule($request);
             $rows = $schedule->get()->map(function ($item) {
                //$row                    = new \StdClass();
                return [
                    "Fecha"         => $item->start,
                    "Centro médico" => $item->campaign->name,
                    "Doctor"        => $item->doctor->first_name ." ". $item->doctor->last_name,
                    "Especialidad"  => $item->speciality_service->name,
                    "Procedimiento" => $item->procedure->name,
                    "Cliente"       => $item->client->data["first_name"] . " " . $item->client->data["last_name"],
                    "Identificación" => $item->client->data["identification"],
                    "Consultorio"   => $item->consulting_room->name,
                    "Estado"        => $item->state_object->name,
                    "Edad"          => $item->client->data["age"],
                    "Teléfono"      => $item->client->data["phone"],
                ];
                return $row;
            });
            return Excel::download(new ConfirmationsExport($rows, array_keys($rows[0])), 'reporte_de_solicitudes.xlsx');

         } catch (\Throwable $th) {
             \Log::error('FALLA EN LA FUNCIÓN publicInfoSchedule  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
             \Log::error($th);
             return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0003',$th->getMessage(),400);
 
         }
     }
    
    public function Actualizacionstate(Request $request) {
        if (isset($request->Asistio)) {
            $Actualizacion = Schedule::find($request->Asistio);
            if($Actualizacion){
                $Actualizacion->state = '56';
                $Actualizacion->save();
            }
            return $Actualizacion;
        } elseif (isset($request->NoAsistio)) {
            $Actualizacion = Schedule::find($request->NoAsistio);
            if($Actualizacion){
                $Actualizacion->state = '57';
                $Actualizacion->save();
            }
            return $Actualizacion;
        }
    }

}
