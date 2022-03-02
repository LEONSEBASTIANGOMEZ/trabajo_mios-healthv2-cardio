<?php

namespace App\Http\Controllers;

use App\Models\DoctorUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class DoctorUserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        try {
            return $this->successResponse(DoctorUser::orderBy('first_name', 'asc')->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        //
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'identification' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $request->password = Hash::make($request->identification);
                $data = DoctorUser::create($request->all());
                $response = $data;
                return $this->successResponse($response, $request->all());
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th, 500);
        }
    }

    /**
     * Display the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function show(DoctorUser $id)
    {
        try {
            if (DoctorUser::find($id)) {
                $response = DoctorUser::find($id);
                return $this->successResponse($response, $id);
            } else {
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th, 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorUser $doctorUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DoctorUser $doctorUser)
    {
        $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'identification' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                DoctorUser::where('id', $request->id)->update($request->all());
                $response = DoctorUser::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th, 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (DoctorUser::find($id)) {
                DoctorUser::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (DoctorUser::onlyTrashed()->find($id)) {
                    return $this->errorResponse('El recurso ya fue eliminado con anterioridad utilice el método restore si desea recuperarlo', 400);
                } else {
                    return $this->errorResponse('No existe el recurso requerido', 400);
                }
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso. Detalle: ' . $th, 500);
        }
    }

    /**
     * Restore the specified resource from storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\Models\Campaign  $Campaign
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (DoctorUser::onlyTrashed()->find($id)) {
                DoctorUser::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (DoctorUser::find($id)) {
                    return $this->errorResponse('El recurso no ha sido eliminado con anterioridad', 400);
                } else {
                    return $this->errorResponse('El recurso no existe', 400);
                }
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso. Detalle: ' . $th, 500);
        }
    }

    /**
     * Display a listing of the resource paginate.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function paginate($per_page)
    {

        try {
            return $this->successResponse(DoctorUser::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(DoctorUser::orderBy('first_name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(DoctorUser::where('first_name', 'like', '%' . $filter . '%')
                    ->orWhere('last_name', 'like', '%' . $filter . '%')
                    ->orWhere('identification', 'like', '%' . $filter . '%')
                    ->orWhere('email', 'like', '%' . $filter . '%')
                    ->orderBy('first_name', 'asc')
                    ->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }


    /**
     * Display a listing of the resource paginate filter.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function byCriterion(Request $request)
    {
        $rules = [
            'criterion' => 'required',
            'value' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $response = DoctorUser::where($request->criterion, $request->value)->get();
                return $this->successResponse($response);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th, 500);
        }
    }
}
