<?php

namespace App\Http\Controllers;

use App\Models\Company;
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
}
