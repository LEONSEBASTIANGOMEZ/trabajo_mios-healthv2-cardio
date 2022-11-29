<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Services\CiuService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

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
                $user->adviser = $advisers[$rw_adviser]->name;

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
}

