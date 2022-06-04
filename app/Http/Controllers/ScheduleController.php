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

// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class ScheduleController extends Controller
{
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
    public function confirmation($id, $user_id)
    {
        try {
            $ScheduleHistory = Schedule::find($id);
            $Schedule = Schedule::where('id', $id)->update(['state' => 13]);
            $TemporalSchedule = TemporalSchedule::where('schedule_id', $id)->update(['state' => 13]);

            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => 25,
                'user_id'            => $user_id

            ]);

            return array(
                'message' => "Confirmacion exitosa",
                'status => 200'
            );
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
    public function cancel($id, $tipify, $user_id)
    {
        try {
            $TemporalSchedule = TemporalSchedule::where('schedule_id', $id)->update(['state' => 11, 'client_id' => null, 'procedure_id' => null, 'schedule_id' => null]);

            $ScheduleHistory  = Schedule::find($id);



            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => $tipify,
                'user_id'            => $user_id

            ]);

            $Schedule         = Schedule::where('id', $id)->delete();

            return array(
                'message' => "Cancelacion exitosa",
                'status => 200'
            );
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
    public function cancelAndBlock($id, $tipify, $user_id)
    {
        try {

            $TemporalSchedule = TemporalSchedule::where('schedule_id', $id)->update(['user_delete' => $user_id]);
            TemporalSchedule::where('schedule_id', $id)->delete();

            $ScheduleHistory  = Schedule::find($id);


            $History = History::create([
                'client_id'          => $ScheduleHistory->client_id,
                'procedure_id'       => $ScheduleHistory->procedure_id,
                'doctor_id'          => $ScheduleHistory->doctor_id,
                'data'               => $ScheduleHistory,
                'tipification_id'    => $tipify,
                'user_id'            => $user_id

            ]);

            $Schedule         = Schedule::where('id', $id)->delete();

            return array(
                'message' => "Cancelacion exitosa",
                'status => 200'
            );
        } catch (\Throwable $th) {
            Log::erro('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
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
                    $response[] = ['date' => $value->start, 'times' => $times, 'quantity' => $quantity];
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
                $speciality_id = $procedure->speciality_id;
                $campaign_id = $procedure->speciality_service->campaign_id;
                $doctorsId = DoctorProcedure::where('procedure_id',$procedure->id)->get()->pluck('doctor_id');
                $consultingRoomsId = ConsultingroomProcedure::where('procedure_id',$procedure->id)->get()->pluck('consultingRoom_id');

                while ($date <= $maxDateAvailable) {
                    $times = GetScheduleAvailableByDay($request);

                    foreach ($times as $value) {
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
                $datos = Schedule::where($field, $id)->orderBy('start', 'desc')->paginate($per_page);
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

        // if($request->document_number != null){
        //     $client = Client::where('identification',$request->document_number)->first();
        //     if($request->doctor_id != null){
        //         $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                             ->where('speciality_id',$request->speciality_id)
        //                             ->where('procedure_id',$request->procedure_id)
        //                             ->where('doctor_id',$request->doctor_id)
        //                             ->where('client_id',$client->id)
        //                             ->whereIn('state',[12,13,14])
        //                             ->whereBetween('start', [$dateStart, $dateEnd])
        //                             ->orderBy('start')
        //                             ->paginate($request->per_page);
        //     }else{
        //         if($request->procedure_id != null){
        //             $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                             ->where('speciality_id',$request->speciality_id)
        //                             ->where('procedure_id',$request->procedure_id)
        //                             ->where('client_id',$client->id)
        //                             ->whereIn('state',[12,13,14])
        //                             ->whereBetween('start', [$dateStart, $dateEnd])
        //                             ->orderBy('start')
        //                             ->paginate($request->per_page);
        //         }else{
        //             if($request->speciality_id != null){
        //                 $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                                 ->where('speciality_id',$request->speciality_id)
        //                                 ->where('client_id',$client->id)
        //                                 ->whereIn('state',[12,13,14])
        //                                 ->whereBetween('start', [$dateStart, $dateEnd])
        //                                 ->orderBy('start')
        //                                 ->paginate($request->per_page);
        //             }else{
        //                 $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                     ->whereIn('state',[12,13,14])
        //                     ->where('client_id',$client->id)
        //                     ->whereBetween('start', [$dateStart, $dateEnd])
        //                     ->orderBy('start')
        //                     ->paginate($request->per_page);
        //             }
        //         }
        //     }
        // }else{
        //     if($request->doctor_id != null){
        //         $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                             ->where('speciality_id',$request->speciality_id)
        //                             ->where('procedure_id',$request->procedure_id)
        //                             ->where('doctor_id',$request->doctor_id)
        //                             ->whereIn('state',[12,13,14])
        //                             ->whereBetween('start', [$dateStart, $dateEnd])
        //                             ->orderBy('start')
        //                             ->paginate($request->per_page);
        //     }else{
        //         if($request->procedure_id != null){
        //             $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                             ->where('speciality_id',$request->speciality_id)
        //                             ->where('procedure_id',$request->procedure_id)
        //                             ->whereIn('state',[12,13,14])
        //                             ->whereBetween('start', [$dateStart, $dateEnd])
        //                             ->orderBy('start')
        //                             ->paginate($request->per_page);
        //         }else{
        //             if($request->speciality_id != null){
        //                 $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                                 ->where('speciality_id',$request->speciality_id)
        //                                 ->whereIn('state',[12,13,14])
        //                                 ->whereBetween('start', [$dateStart, $dateEnd])
        //                                 ->orderBy('start')
        //                                 ->paginate($request->per_page);
        //             }else{
        //                 $schedules = Schedule::where('campaign_id',$request->campaign_id)
        //                     ->whereIn('state',[12,13,14])
        //                     ->whereBetween('start', [$dateStart, $dateEnd])
        //                     ->orderBy('start')
        //                     ->paginate($request->per_page);
        //             }
        //         }
        //     }
        // }

        return $this->successResponse($schedules,$request->per_page);
        // try {
        //     return $this->successResponse(History::where('client_id', (int)$client)->where('data->campaign_id',$campaign)->where('data->state','!=',55)->orderBy($sort_field, $sort_order)->paginate($per_page), $per_page);
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar listar los recursos.'.$th, 500);
        // }
    }

    public function scheduleDownload(Request $request){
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
                                    ->get();
            }else{
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                            ->whereIn('state',[12,13,14])
                            ->where('client_id',$client->id)
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->get();;
            }
        }else{
            if($request->doctor_id != null){
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                                    ->where('doctor_id',$request->doctor_id)
                                    ->whereIn('state',[12,13,14])
                                    ->whereBetween('start', [$dateStart, $dateEnd])
                                    ->orderBy('start')
                                    ->get();;
            }else{
                $schedules = Schedule::where('campaign_id',$request->campaign_id)
                            ->whereIn('state',[12,13,14])
                            ->whereBetween('start', [$dateStart, $dateEnd])
                            ->orderBy('start')
                            ->get();
            }
        }
        $rows = [];
        foreach ($schedules as $schedule) {
            $row['Identificacion'] = $schedule->client->identification;
            $row['Usuario'] = $schedule->client->data['first_name']. ' ' .$schedule->client->data['last_name'];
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
}
