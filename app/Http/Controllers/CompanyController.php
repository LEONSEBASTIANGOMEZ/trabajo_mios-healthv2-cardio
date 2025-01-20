<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\CompanyProcedureModel;
use App\Models\CompanyDoctorModel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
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
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name'          => 'required',
            'code'          => 'required',
            'type_id'       => 'required',
            'state'         => 'required',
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
                'type_id'           => $request->type_id,
                'state_agreement'   => $request->state,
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
     *
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function show(Company $company)
    {
        //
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
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Company $company)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Company  $company
     * @return \Illuminate\Http\Response
     */
    public function destroy(Company $company)
    {
        //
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
          \Log::error($th);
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
         $deleted = CompanyProcedureModel::where('company_id', $request->id_company)->delete();

         #Creamos la  el paquete a guardar
         $id_procedures = $request->data;
         $data = array();
         foreach ($id_procedures as $key => $r) {
              $insert = array();
              $insert['company_id'] = $request->id_company;
              $insert['procedure_id'] =  $r['id_procedure'];
              $insert['created_at'] = date('Y-m-d H:i:s');
              $data[] = $insert;
         }

        #Registramos
        $response = CompanyProcedureModel::insert($data);
        return $this->successResponse('Se realizó el registro de forma satisfactoria.', Response::HTTP_OK);
        
       } catch (\Throwable $th) {
         \Log::error($th);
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
          \Log::error($th);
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
        $data = CompanyProcedureModel::select('company_procedure.*',
            'procedures.name',
            'procedures.speciality_id',
            'procedures.cups',
            'procedures.code',
            'procedures.procedure_type',

            'companies.name as name_companies',
            'companies.code  as code_companies'
            )
            ->join('procedures', 'procedures.id', '=', 'company_procedure.procedure_id')
            ->join('companies', 'companies.id', '=', 'company_procedure.company_id')
            ->where('company_procedure.company_id',$request->id_company)->get();
        return $this->successResponse($data, Response::HTTP_OK);

       } catch (\Throwable $th) {
          \Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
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
          \Log::error($th);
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
        $data = CompanyProcedureModel::select('company_procedure.*',
            'procedures.name',
            'procedures.speciality_id',
            'procedures.cups',
            'procedures.code',
            'procedures.procedure_type',
            'companies.name as name_companies',
            'companies.code  as code_companies'
            )
            ->join('procedures', 'procedures.id', '=', 'company_procedure.procedure_id')
            ->join('companies', 'companies.id', '=', 'company_procedure.company_id')
            ->where('company_procedure.procedure_id',$request->id_procedure)->get();
        return $this->successResponse($data, Response::HTTP_OK);

       } catch (\Throwable $th) {
          \Log::error($th);
         return $this->errorResponse('Ocurrió un error al crear el registro'.$th, Response::HTTP_NOT_FOUND);
       }
    }
}
