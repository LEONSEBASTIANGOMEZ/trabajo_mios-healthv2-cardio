<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class ProcedureController extends Controller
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
            return $this->successResponse(Procedure::orderBy('name', 'asc')->get());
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
            'name'          => 'required',
            'speciality_id' => 'required',
            'duration'      => 'required',
            'data'          => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $data = Procedure::create($request->all());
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
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (Procedure::find($id)) {
                $response = Procedure::find($id);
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
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function edit(Procedure $procedure)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        //
        $rules = [
            'id'            => 'required',
            'name'          => 'required',
            'speciality_id' => 'required',
            'duration'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                Procedure::where('id', $request->id)->update([
                    'name'=>$request->name,
                    'speciality_id'=>$request->speciality_id,
                    'duration'=>$request->duration
                ]);
                $response = Procedure::where('id', $request->id);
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
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Procedure::find($id)) {
                Procedure::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Procedure::onlyTrashed()->find($id)) {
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
     * @param  \App\Models\Procedure  $Procedure
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Procedure::onlyTrashed()->find($id)) {
                Procedure::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Procedure::find($id)) {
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
            return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by speciality.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/16
     * @return \Illuminate\Http\Response
     */
    public function procedureBySpeciality($speciality)
    {
        try {
            return $this->successResponse(Procedure::where('speciality_id', $speciality)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function procedureByCampaign($campaign){
        try {
            $specialities = SpecialityService::where('campaign_id',$campaign)->get()->pluck('id');

            return $this->successResponse(Procedure::whereIn('speciality_id', $specialities)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/27
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(Procedure::where('name', 'like', '%' . $filter . '%')
                    ->orWhereHas('speciality_service', function ($query) use ($filter) {
                        return $query->where('name', 'like', '%' . $filter . '%');
                    })
                    ->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

     /**  Lista de administración de examenes
     * date 05/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?speciality=ortopedia&number_id=1018511653&procedure=ra
     * @link http://127.0.0.1:8007/api/admin/manageDoctors?speciality=ortopedia&number_id=1018511653&procedure=ra
     * @return \Illuminate\Http\Response |
     * @example {
        *    "doctor_name": "JULIO CESAR MURILLO PINTO",
        *    "doctor_id": 320,
        *    "id_number": "1053323524",
        *    "medical_center": "Clínica la Colina",
        *    "medical_center_id": 2,
        *    "total_speciality": 1,
        *    "doctor_speciality": [
        *        {
        *            "id": 45,
        *            "name": "UROLOGIA"
        *        }
        *    ],
        *    "total_test": 1,
        *    "doctor_tests": [
        *        {
        *            "id": 266,
        *            "name": "UROLOGIA"
        *        }
        *    ]
        *}
     */

    public function listAdminProcedure(Request $request)
    {
        //try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            //información de acuerdo a los filtros
            $data = Procedure::with(['doctor' => function ($query) {
                if (isset($request->number_id) && $request->number_id != '') {
                    $query->where('identification', 'like', "%{$request->number_id}%");
                }
            }])
            ->with(['speciality_service' => function ($query) {
                if (isset($request->speciality) && $request->speciality != '') {
                    $query->where('name', 'like', "%{$request->speciality}%");
                }
            }])
            ->with(['procedure' => function ($query) {
                if (isset($request->procedure) && $request->procedure != '') {
                    $query->where('name', 'like', "%{$request->procedure}%");
                }
            }])
            ->orderBy('id','DESC')->get()->toArray();

        /* } catch (\Throwable $th) {
            //throw $th;
        } */

    }
}
