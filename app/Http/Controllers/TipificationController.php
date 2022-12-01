<?php

namespace App\Http\Controllers;

use App\Models\Tipification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class TipificationController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(Tipification::all());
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
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $rules = [
            'name'         => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $data = Tipification::create($request->all());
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (Tipification::find($id)) {
                $response = Tipification::find($id);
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
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function tipificationByAction($action)
    {
        try {
            if (Tipification::where('action', $action)) {
                $response = Tipification::where('action', $action)->get();
                return $this->successResponse($response);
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
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function edit(Tipification $Tipification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        //
        $rules = [
            'id'           => 'required',
            'name'         => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                Tipification::where('id', $request->id)->update($request->all());
                $response = Tipification::where('id', $request->id);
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Tipification::find($id)) {
                Tipification::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Tipification::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Tipification  $Tipification
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Tipification::onlyTrashed()->find($id)) {
                Tipification::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Tipification::find($id)) {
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
    /**  Tipificar de acuerdo a la gestion de la cita
     * date 01/12/2022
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
    public function tipificationManagement(Request $request)
    {
        $resp = Tipification::with(['action_object' => function ($query) {
            $query->where('parameter_type_id', 2);
         }])->get();

          //Mapenado información para entregarla de acuerdo a la necesidad del front
        $resp->map(function($management) {

            $info_accion = [];
            $info_cita = [];

            if ($management->action_object['parameter_type_id'] == 3) {

                print_r($management->toArray());
                exit;
            }else {
                # code...
            }
            return [
                'management'=>$management->action_object,
                'motivo'=>''

            ];
          });

         print_r($resp->toArray());
         exit;
    }
}
