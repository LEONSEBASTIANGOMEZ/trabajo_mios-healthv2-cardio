<?php

namespace App\Http\Controllers;

use App\Models\DoctorProcedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DoctorProcedureController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            return $this->successResponse(DoctorProcedure::all());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. ', 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'doctor_id'            => 'required',
            'speciality_id'            => 'required',
            'procedure_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                if ( DoctorProcedure::where("doctor_id",$request->doctor_id)
                    ->where("speciality_id",$request->speciality_id)->where("procedure_id",$request->procedure_id)->count() == 0){
                        $data = DoctorProcedure::create($request->all());
                        $response = $data;
                        return $this->successResponse($response, $request->all());    
                }
                else{
                    return $this->errorResponse('El exámen seleccionado ya ha sido adicionado con anterioridad.', 500);                    
                }
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    /**
     * Display the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @param  \App\Models\DoctorProcedure  $doctorProcedure
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (DoctorProcedure::find($id)) {
                $response = DoctorProcedure::find($id);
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
     * Display a listing of the resource by consultingRoom.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @return \Illuminate\Http\Response
     */
    public function doctorProcedureByUser($user)
    {
        try {
            return $this->successResponse(DoctorProcedure::where('doctor_id', $user)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @param  \App\Models\DoctorProcedure  $doctorProcedure
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorProcedure $doctorProcedure)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DoctorProcedure  $doctorProcedure
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DoctorProcedure $doctorProcedure)
    {
        //
        $rules = [
            'id'                 => 'required',
            'doctor_id'            => 'required',
            'procedure_id'      => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                DoctorProcedure::where('id', $request->id)->update($request->all());
                $response = DoctorProcedure::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/15
     * @param  \App\Models\DoctorProcedure  $doctorProcedure
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (DoctorProcedure::find($id)) {
                DoctorProcedure::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (DoctorProcedure::onlyTrashed()->find($id)) {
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
     * Display a listing of the resource by user group by speciality
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/16
     * @return \Illuminate\Http\Response
     */
    public function doctorProcedureByUserGroupBySpeciality($user)
    {
        try {
            return $this->successResponse(DoctorProcedure::select('speciality_id')->where('doctor_id', $user)->groupBy('speciality_id')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }
}
