<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $per_page = $request->per_page == null ? 5 : $request->per_page;
            $from_page = $request->from_page == null ? 1 : $request->from_page;

            Paginator::currentPageResolver(function () use ($from_page) {
                return $from_page;
            });

            $campanies = Company::Type($request->type_id)->Name($request->name)->paginate($per_page);

            return $this->successResponse($campanies, Response::HTTP_OK);
        } catch (\Throwable $th) {
            \Log::error('Ocurrio un error listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error listar los recursos. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Metodo que retorna tdos los recursos 
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     */
    public function list(){
        try {
           return $this->successResponse(Company::all(), Response::HTTP_OK);
        } catch (\Throwable $th) {
            \Log::error('Ocurrio un error listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error listar los recursos. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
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
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * {
    *   "name": "empresa prueba4",
    *   "code": 12345,
    *   "type_id": 17908,
    *   "state": 1,
    *   "procedures":[1,6]
    *  }
     */
    public function store(Request $request)
    {
        $rules = [
            'name'          => 'required',
            'code'          => 'required',
            'type_id'       => 'required',
            'procedures'    => 'required|array'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 400);
        }

        try {
            DB::beginTransaction();
            $procedures = $request->procedures;

            $company = Company::create([
                'name'              => $request->name,
                'code'              => $request->code,
                'type_id'           => $request->type_id
            ]);

            /** Crea registros en la tabla pivot con procedimientos */
            $company->procedures()->attach($procedures);

            DB::commit();

            return $this->successResponse('Se ha creado la empresa con exito.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Ocurrio un error al crear el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al crear el recurso solicitado. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $company = Company::find($id);
            return $this->successResponse($company, Response::HTTP_OK);
        } catch (\Throwable $th) {
            \Log::error('Ocurrio un error listar el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error listar el recurso. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function edit(Company $company)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {
        try {
            DB::beginTransaction();
            $procedures = $request->procedures;
            
            /** Si ya existe una empresa con ese codigo asignaco no puede cambiarlo */
            $company_validation = Company::where('code',$request->code)->where('id','!=',$id)->first();

            if(isset($company_validation)){
                return $this->errorResponse('Ya existe una empresa con ese código asignado.', 400);
            }

            $company = Company::find($id);
            $company->name = $request->name;
            $company->code = $request->code;
            $company->type_id = $request->type_id;
            $company->state_agreement = $request->state;

            /** actualiza registros en la tabla pivot con procedimientos */
            $company->procedures()->sync($procedures);

            $company->save();

            DB::commit();
            return $this->successResponse('Actualizado correctamente.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Ocurrio un error al crear el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al crear el recurso solicitado. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $company = Company::find($id);
            
            if(!isset($company)){
                return $this->errorResponse('No existe ninguna empresa para eliminar.', 400);
            }

            $company->delete();
          
            // Eliminar las relaciones en la tabla pivot
            // $company->procedures()->delete();
            
            DB::commit();
            return $this->successResponse('Eliminado correctamente.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Ocurrio un error al eliminar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al eliminar el recurso solicitado. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Funcion que actualiza el estado
     * @author: Angie Julieth Vargas 
     * @created_at: 2025-01-20
     */
    public function updateState(Request $request,$id){
        try {
            DB::beginTransaction();
            $company = Company::find($id);

            if(!isset($company)){
                return $this->errorResponse('No existe ninguna empresa para activar/desactivar.', 400);
            }
            $company->state_agreement = $request->state;
            $company->save();

            DB::commit();

            return $this->successResponse('Actualizado correctamente.', Response::HTTP_OK);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Ocurrio un error al actualiza el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al actualiza el recurso solicitado. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
