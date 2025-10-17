<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyProcedureModel;
use App\Models\CompanyDoctorModel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;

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

            $companies = Company::Type($request->type_id)
            ->Name($request->name)
            ->orderBy('id','desc')
            ->paginate($per_page);


            $companies->getCollection()->transform(function ($sql) {
                $name_type = $sql->resources->name; // Accede a la relación `resources`

                return [
                    'id' => $sql->id,
                    'name' => $sql->name,
                    'code' => $sql->code,
                    "state_adults"        =>  ($sql->state_adults == 1) ? 'Activo': 'Inactivo' ,
                    "state_pediatric"     =>  ($sql->state_pediatric == 1) ? 'Activo' : 'Inactivo',
                    'type_id' => $name_type,
                ];
            });

            return $this->successResponse($companies, Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error listar los recursos. Detalle: ' . $th);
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
            Log::error('Ocurrio un error listar los recursos. Detalle: ' . $th);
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
            'type_id'       => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 400);
        }

        try {
             /** Si ya existe una empresa con ese codigo asignaco no puede cambiarlo */
            $company_validation = Company::where('code',$request->code)->first();

            if(isset($company_validation)){
                return $this->errorResponse('Ya existe una empresa con ese código asignado.', 400);
            }

            DB::beginTransaction();
            $procedures = $request->procedures ?? [];

            $company = Company::create([
                'name'              => $request->name,
                'code'              => $request->code,
                'type_id'           => $request->type_id,
                'state_adults'      => $request->state_adults,
                'state_pediatric'   => $request->state_pediatric
            ]);

            /** Crea registros en la tabla pivot con procedimientos */
            $validation_procedures = Company::relationProcedures($procedures,$company->id,$company->state_adults,$company->state_pediatric);
            if($validation_procedures == true){
                DB::commit();
                return $this->successResponse('Se ha creado la empresa con exito.', Response::HTTP_OK);
            }else{
                DB::rollBack();
                return $this->errorResponse('Ocurrio un error al crear la relación de procedimientos.', 400);
            }



        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Ocurrio un error al crear el recurso solicitado. Detalle: ' . $th);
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
            $company = Company::with('procedures')->find($id);

            $procedures = $company->procedures;
            $data_pro = [];
            foreach ($procedures as $value) {
                $data_pro[] = $value->id;
            }

            $data = [
                "id"        =>  $company->id,
                "name"      =>  $company->name,
                "code"      =>  $company->code,
                "state_adults"        =>  $company->state_adults,
                "state_pediatric"     =>  $company->state_pediatric,
                "type_id"   =>  $company->type_id,
                "procedures" => $data_pro
            ];

            return $this->successResponse($data, Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error listar el recurso. Detalle: ' . $th);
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

            $company = Company::find($id); // si no llega la data para actualizar deja la misma

            if(!isset($company)){
                return $this->errorResponse('No exite una empresa con id: '.$id.' para actualizar', 400);
            }

            $company->name = $request->name ?? $company->name;
            $company->code = $request->code ?? $company->code;
            $company->type_id = $request->type_id ?? $company->type_id;
            $company->state_agreement = $request->state ?? $company->state_agreement;
            $company->state_adults = $request->state_adults ?? $company->state_adults;
            $company->state_pediatric = $request->state_pediatric ?? $company->state_pediatric;

            $validation_procedures = Company::relationProcedures($procedures,$company->id,$company->state_adults,$company->state_pediatric);
            $company->save();

            if($validation_procedures == true){
                DB::commit();
                return $this->successResponse('Actualizado correctamente.', Response::HTTP_OK);
            }else{
                DB::rollBack();
                return $this->errorResponse('Ocurrio un error al actualizar la relación de procedimientos.', 400);
            }


        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('Ocurrio un error al crear el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al crear el recurso solicitado. Detalles:'.$th, Response::HTTP_INTERNAL_SERVER_ERROR);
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
            Log::error('Ocurrio un error al eliminar el recurso solicitado. Detalle: ' . $th);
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
            Log::error('Ocurrio un error al actualiza el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al actualiza el recurso solicitado. Detalles:'.$th->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }



    /**
     * Api que permite relacionar las empresas hacia los medicos
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function CompanyDoctor(Request $request)
    {
       try {
         //Relación de transición, eliminamos todos los registros
         $deleted = CompanyDoctorModel::where('id_company', $request->id_company)->delete();

         #Creamos la  el paquete a guardar
         $id_companys = $request->data;
         $data = array();
         foreach ($id_companys as $key => $r) {
              $insert = array();
              $insert['id_company'] = $request->id_company;
              $insert['id_doctor'] =  $r['id_doctor'];
              $insert['created_at'] = date('Y-m-d H:i:s');
              $data[] = $insert;
         }

        #Registramos
        $response = CompanyDoctorModel::insert($data);
        return $this->successResponse('Se realizó el registro de forma satisfactoria.', Response::HTTP_OK);

       } catch (\Throwable $th) {
           Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }


    /**
     * Api que permite relacionar las empresas hacia los medicos
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function DoctorCompany(Request $request)
    {
       try {
         //Relación de transición, eliminamos todos los registros
         $deleted = CompanyDoctorModel::where('id_doctor', $request->id_doctor)->delete();

         #Creamos la  el paquete a guardar
         $id_companys = $request->data;
         $data = array();
         foreach ($id_companys as $key => $r) {
              $insert = array();
              $insert['id_doctor'] = $request->id_doctor;
              $insert['id_company'] =  $r['id_company'];
              $insert['created_at'] = date('Y-m-d H:i:s');
              $data[] = $insert;
         }

        #Registramos
        $response = CompanyDoctorModel::insert($data);
        return $this->successResponse('Se realizó el registro de forma satisfactoria.', Response::HTTP_OK);

       } catch (\Throwable $th) {
          Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }


     /**
     * Api que permite relacionar las empresas hacia los examenes
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function CompanyProcedure(Request $request)
    {
       try {
         //Relación de transición, eliminamos todos los registros
         $deleted = CompanyProcedureModel::where('company_id', $request->id_company)
         ->where('type_company', $request->type_company)
         ->delete();

         #Creamos la  el paquete a guardar
         $id_procedures = $request->data;
         $data = array();
         foreach ($id_procedures as $key => $r) {
              $insert = array();
              $insert['company_id'] = $request->id_company;
              $insert['procedure_id'] =  $r['id_procedure'];
              $insert['created_at'] = date('Y-m-d H:i:s');
              $insert['type_company'] = $request->type_company;
              $data[] = $insert;
         }

        #Registramos
        $response = CompanyProcedureModel::insert($data);
        return $this->successResponse('Se realizó el registro de forma satisfactoria.', Response::HTTP_OK);

       } catch (\Throwable $th) {
         Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }



    /**
     * Api que obtener los doctores de una compañia
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function GetCompanyDoctor(Request $request)
    {
       try {
        $data = CompanyDoctorModel::select('company_doctor.*',
            'doctors.code',
            'doctors.full_name',
            'companies.name as name_companies',
            'companies.code  as code_companies')
            ->join('doctors', 'doctors.id', '=', 'company_doctor.id_doctor')
            ->join('companies', 'companies.id', '=', 'company_doctor.id_company')
            ->where('company_doctor.id_company',$request->id_company)->get();
        return $this->successResponse($data, Response::HTTP_OK);

       } catch (\Throwable $th) {
          Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }

    /**
     * Api que obtener los procedimientos de una compañia
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function GetCompanyProcedure(Request $request)
    {
        try {
            $query = CompanyProcedureModel::select(
                'company_procedure.*',
                'procedure_speciality_services.id as procedure_specialty_service_id',
                'procedures.name',
                'procedures.speciality_id',
                'procedures.cups',
                'procedures.code',
                'procedures.procedure_type',
                'companies.name as name_companies',
                'companies.code as code_companies'
            )
                ->join('procedure_speciality_services', 'procedure_speciality_services.id', '=', 'company_procedure.procedure_id')
                ->join('procedures', 'procedures.id', '=', 'procedure_speciality_services.procedure_id')
                ->join('companies', 'companies.id', '=', 'company_procedure.company_id');

            if ($request->has('id_company')) {
                $query->where('company_procedure.company_id', $request->id_company);
            }

            if ($request->has('type_company') && in_array($request->type_company, ['ADULTO', 'PEDIATRICO'])) {
                $query->where('company_procedure.type_company', $request->type_company);
            }

            $data = $query->get();

            return $this->successResponse($data, Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse(
                'Ocurrió un error al obtener los procedimientos: ' . $th->getMessage(),
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }



     /**
     * Api que obtener las compañias de un doctor
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function GetDoctorCompany(Request $request)
    {
       try {
        $data = CompanyDoctorModel::select('company_doctor.*',
            'doctors.code',
            'doctors.full_name',
            'companies.name as name_companies',
            'companies.code  as code_companies')
            ->join('doctors', 'doctors.id', '=', 'company_doctor.id_doctor')
            ->join('companies', 'companies.id', '=', 'company_doctor.id_company')
            ->where('company_doctor.id_doctor',$request->id_doctor)->get();
        return $this->successResponse($data, Response::HTTP_OK);

       } catch (\Throwable $th) {
          Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }

    /**
     * Api que obtener procedimientos de un doctor
     * Autor : Fabio Garcia
     * @return \Illuminate\Http\Response
     */
    public function GetProcedureCompany(Request $request)
    {
        try {
            $data = CompanyProcedureModel::select(
                'company_procedure.*',
                'procedures.name',
                'procedures.speciality_id',
                'procedures.cups',
                'procedures.code',
                'procedures.procedure_type',
                'companies.name as name_companies',
                'companies.code  as code_companies'
            )
                ->join('procedure_speciality_services', 'procedure_speciality_services.id', 'company_procedure.procedure_id')
                ->join('procedures', 'procedures.id', '=', 'procedure_speciality_services.procedure_id')
                ->join('companies', 'companies.id', '=', 'company_procedure.company_id')
                ->where('company_procedure.procedure_id', $request->id_procedure)->get();
            return $this->successResponse($data, Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Ocurrió un error al crear el registro' . $th, Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Api publica que lista las empresas segun el tipo de convenio
     * @author: Angie Julieth Vargas
     * @return array
     * @param : $type_id integer
     * @created_at: 2025-01-21
     */
    public function agreement($type_id){
        try {
            $companies = Company::where('type_id',$type_id)->cursor();
            return $this->successResponse($companies, Response::HTTP_OK);
        } catch (\Throwable $th) {
            Log::error($th);
            return $this->errorResponse('Ocurrió un error al retornar el registro'.$th, Response::HTTP_NOT_FOUND);
        }
    }
}
