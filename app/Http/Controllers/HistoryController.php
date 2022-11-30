<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Services\CiuService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use App\Models\Parameter;

class HistoryController extends Controller
{
    private $ciuService;

    public function __construct(CiuService $ciuService)
    {
        $this->ciuService = $ciuService;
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
            return $this->successResponse(History::all());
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
            'client_id'    => 'required',
            'procedure_id' => 'required',
            'doctor_id'    => 'required',
            'action'       => 'required',
            'observations' => 'required',
            'data'         => 'required',
            'user_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $data = History::create($request->all());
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
     * @param  \App\Models\History  $History
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (History::find($id)) {
                $response = History::find($id);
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
     * @param  \App\Models\History  $History
     * @return \Illuminate\Http\Response
     */
    public function edit(History $History)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\History  $History
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'           => 'required',
            'client_id'    => 'required',
            'procedure_id' => 'required',
            'doctor_id'    => 'required',
            'action'       => 'required',
            'observations' => 'required',
            'data'         => 'required',
            'user_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                History::where('id', $request->id)->update($request->all());
                $response = History::where('id', $request->id);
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
     * @param  \App\Models\History  $History
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (History::find($id)) {
                History::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (History::onlyTrashed()->find($id)) {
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
     * @param  \App\Models\History $History
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (History::onlyTrashed()->find($id)) {
                History::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (History::find($id)) {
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
     * Display a listing of the resource paginate by client.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/21
     * @return \Illuminate\Http\Response
     */
    public function paginateHistoryByclient(Request $request,$per_page, $client, $campaign, $sort_field, $sort_order)
    {
        try {

             $info = History::where([
                 ['client_id', (int)$client],
                 ['data->campaign_id',$campaign],
                 ['data->state','!=',55]
             ])
             ->with('state')
             ->orderBy($sort_field, $sort_order)
             ->get();

            $info_adviser = $info->pluck('user_id')->unique()->toArray();
            $advisers = $this->ciuService->getMergeRrhhData($info_adviser);


            $resp = $info->map(function($user) use($advisers) {

                $rw_adviser = array_search($user->user_id, array_column($advisers,'rrhh_id')); //buscando al usuario que gestiono la cita del paciente
                $user->adviser = $advisers[$rw_adviser]->name ?? '';

                //Dado que el estado no existia en la tabla historie se tomara la tipificación para dar un estado de la cita
                if (empty($user->state)||$user->state == ''  ) {
                    $name = $user->tipification['action_object']['name'];
                    $user->state_name = $name;
                }else {
                    $user->state_name = $user->state['name'];
                }
                return $user;
                });

            //Se presenta problema al user la funcion paginado de Eloquent. Se usa Paginator para solventarlo
            $totalGroup = $info->count();
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $per_page == null ? 5 : $per_page;


            $response = new LengthAwarePaginator($resp->forPage($page, $per_page), $totalGroup, $per_page, $page, [
                'path' => Paginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]);

            return $this->successResponse($response);

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN paginateHistoryByclient  DEL CONTROLADOR  HistoryController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_HC0001',$th->getMessage(),400);
        }
    }

    /**  Historico de una cita
     * date 29/11/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?id_schedule=96195
     * @link http://127.0.0.1:8007/api/history/dating_history?id_schedule=96195
     * @return \Illuminate\Http\Response |
     * @example {
        *"doctor_name": "VIVIANA ANDREA CAMACHO MUÑOZ",
        *"procedure_name": "AMNIOCENTESIS",
        *"state": "Cancelada",
        *"state_id": 16,
        *"tipification": "Motivos Costos",
        *"tipification_action": 16,
        *"adviser": "Lina Hueso",
        *"created_at": "2022-11-29 08:58:47",
        *"updated_at": "2022-11-29 08:58:47",
        *"name_client": "Lina Fernanda Hueso Martínez"
        *}
     */
    public function datingHistory(Request $request)
    {
        try {

            //Se utliza DB::table dato que no trae información con la condición  ("JSON_EXTRACT(histories.data,'$.id') = ".$request->id_schedule)  propiamente el modelo History
            $stories = \DB::table('histories')
            ->leftJoin('procedures', 'histories.procedure_id', '=', 'procedures.id')
            ->leftJoin('doctors', 'histories.doctor_id', '=', 'doctors.id')
            ->leftJoin('parameters', 'histories.state_id', '=', 'parameters.id')
            ->leftJoin('tipifications', 'histories.tipification_id', '=', 'tipifications.id')
            ->leftJoin('clients', 'histories.client_id', '=', 'clients.id')
            ->whereRaw("JSON_EXTRACT(histories.data,'$.id') = ".$request->id_schedule)
            ->orderBy('histories.id','DESC')
            ->get([
                'histories.data',
                \DB::raw("json_extract(clients.data, '$.first_name') AS first_name_client"),
                \DB::raw("json_extract(clients.data, '$.last_name') AS last_name_client"),
                \DB::raw("CONCAT(doctors.first_name,' ',doctors.last_name) AS  doctor_name"),
                'procedures.name AS procedure_name',
                'parameters.name AS state',
                'parameters.id AS state_id',
                'tipifications.name AS tipification',
                'tipifications.action AS tipification_action',
                'tipifications.id AS tipification_id',
                'histories.user_id AS adviser',
                'histories.created_at',
                'histories.updated_at'
            ]);

            $info_adviser = $stories->pluck('adviser')->unique()->toArray();
            $advisers = $this->ciuService->getMergeRrhhData($info_adviser); //Se utliliza el merge de ciu en caso futuro de necesitar otra información del agente


            //Mapenado información para entregarla lo más clara posible
            $stories->map(function($history) use($advisers)  {

                $rw_adviser = array_search($history->adviser, array_column($advisers,'rrhh_id')); //buscando al usuario que gestiono la cita del paciente
                $history->adviser = $advisers[$rw_adviser]->name ?? 'Agente no encontrado' ;


                $data = json_decode($history->data,TRUE);
                $history->appointment_date =  $data['start'];

                if (empty($history->state) || $history->state == '' ) { //pensado para los datos antiguos que no poseian un state en la tabla histories
                    $state = Parameter::whereId($history->tipification_action)->first();
                    $history->state =  $state->name ;
                    $history->state_id = $state->id;
                }

                $morphemes = substr($history->state, -2); //Conjugado verbo -¿por que?-|Por que si XD|
                if ($morphemes == 'ar') {
                    $combine = 'ada';
                    $history->state = str_replace($morphemes,$combine,$history->state);
                }

                $history->name_client = str_replace('"','',$history->first_name_client.' '.$history->last_name_client);

                //Eliminado información innecesaria
                unset($history->first_name_client);
                unset($history->tipification_action);
                unset($history->last_name_client);
                unset($history->data);


                return $history;

                });

            return $this->successResponse($stories);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN datingHistory  DEL CONTROLADOR  HistoryController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_HC0002',$th->getMessage(),400);
        }
    }
}

