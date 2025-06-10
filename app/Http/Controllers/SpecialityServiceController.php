<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Entity;
use App\Models\EntityService;
use Illuminate\Http\Request;
use App\Models\SpecialityService;
use Illuminate\Support\Facades\Log;
use App\Models\EntitySpecialityservice;
use Illuminate\Support\Facades\Validator;
use App\Models\DoctorProcedure;
use App\Models\Campaign;
use App\Models\Company;
use Illuminate\Http\Response;

class SpecialityServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(SpecialityService::orderBy('name', 'asc')
                                                            ->with('campaign')
                                                            ->get());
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
     * Fecha creación:  2021/11/26
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name'        => 'required',
            'campaign_id' => 'required',
            'code' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $data = SpecialityService::create($request->all());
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\SpecialityService  $SpecialityService
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (SpecialityService::find($id)) {
                $response = SpecialityService::find($id);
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\SpecialityService  $SpecialityService
     * @return \Illuminate\Http\Response
     */
    public function edit(SpecialityService $SpecialityService)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SpecialityService  $SpecialityService
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'          => 'required',
            'name'        => 'required',
            'campaign_id' => 'required',
            'code' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                SpecialityService::where('id', $request->id)->update($request->all());
                $response = SpecialityService::where('id', $request->id);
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\SpecialityService  $SpecialityService
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (SpecialityService::find($id)) {
                SpecialityService::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (SpecialityService::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\SpecialityService $SpecialityService
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (SpecialityService::onlyTrashed()->find($id)) {
                SpecialityService::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (SpecialityService::find($id)) {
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
            return $this->successResponse(SpecialityService::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by campaign.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/02
     * @return \Illuminate\Http\Response
     */
    public function specialityByCampaign($campaign, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'company' => 'numeric|exists:companies,id',
                'age_group' => 'string'
            ], [
                'company.numeric' => 'El company debe ser numérico.',
                'company.exists' => 'El company no existe.',
                'age_group.string' => 'age_group debe ser tipo texto.',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    "message" => "Petición invalida",
                    "errors" => implode(", ", $validator->errors()->all()),
                    "status_code" => Response::HTTP_BAD_REQUEST
                ], Response::HTTP_BAD_REQUEST);
            }
            $specialties = SpecialityService::where('campaign_id', $campaign);
            if ($request->company || $request->age_group) {
                $specialties = $specialties->join(
                    "procedure_speciality_services",
                    "procedure_speciality_services.speciality_service_id",
                    "speciality_services.id"
                )->join(
                    "company_procedure",
                    "company_procedure.procedure_id",
                    "procedure_speciality_services.id"
                );
                if ($request->company) {
                    $specialties = $specialties->where("company_procedure.company_id", $request->company);
                }
                if ($request->age_group) {
                    $specialties = $specialties->where("company_procedure.type_company", $request->age_group);
                }
            }

            $specialties = $specialties->distinct()
            ->get([
                "speciality_services.id",
                "speciality_services.name",
                "speciality_services.code"
            ]);
            return $this->successResponse($specialties);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function specialityByCodeCampaign($code_campaign)
    {
        try {
            $campaign= Campaign::where('code', $code_campaign)->first();
            return $this->successResponse(SpecialityService::where('campaign_id', $campaign->id)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function specialityByCampaignEntity(Request $request)
    {
        try {
            $entity = Entity::where('name', $request->entity)->first();


            $entityService = EntityService::where('entity_id',$entity->id)->get()->pluck('specialityService_id');

            return $this->successResponse(SpecialityService::whereIn('id', $entityService)
                                                            ->where('campaign_id', $request->campaignId)
                                                            ->orderBy('name', 'asc')
                                                            ->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by campaign.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/02
     * @return \Illuminate\Http\Response
     */
    public function specialityByDoctor($doctor)
    {
        try {

            return $this->successResponse(Doctor::select('speciality_id')->where('user_id', $doctor)->distinct()->get());
        } catch (\Throwable $th) {
            Log::info('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**Display a listing of the resource paginate filter.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/27
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(SpecialityService::orderBy('name', 'asc')->paginate($per_page), $per_page);
            } else {
                    return $this->successResponse(SpecialityService::where('name', 'like', '%' . $filter . '%')
                    ->orWhereHas('campaign', function ($query) use ($filter) {
                        return $query->where('name', 'like', '%' . $filter . '%');
                    })
                    ->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }



      /**  Configurar especialidades medicos
     * date 01/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?campaign_id=1
     * @link http://127.0.0.1:8007/api/specialties/config?campaign_id=1
     * @return \Illuminate\Http\Response |
     * @example   {
       * "id": 1,
       * "name": "ANESTESIOLOGIA",
       * "campaign_id": 1,
       * "template_id": 10,
       * "campaign": {
       *     "id": 1,
       *     "name": "Clínica del Country"
       * },
       * "procedure": [
       *     {
       *         "id": 11,
       *         "name": "TELEPREADMISION",
       *         "speciality_id": 1,
       *         "duration": 20,
       *         "data": null,
       *         "observation": null,
       *         "path_preparation": null,
       *         "path_file_name": null,
       *         "examenOld_id": 2482,
       *         "speciality_service": {
       *             "id": 1,
       *             "name": "ANESTESIOLOGIA",
       *             "campaign_id": 1,
       *             "template_id": 10,
       *             "campaign": {
       *                 "id": 1,
       *                 "name": "Clínica del Country"
       *             }
       *         }
       *     } ],
       *  "select_speciality": false
       *  }
     */
    public function configureDoctorSpecialties(Request $request)
    {
        try {
            if (isset($request->doctor_id) && $request->doctor_id != '') {

                $all_data = SpecialityService::campaignid($request->campaign_id)->with('procedure')->get();

                $confirm_doctor = \DB::table('speciality_services')
                ->join('doctor_procedures', 'speciality_services.id', '=', 'doctor_procedures.speciality_id')
                ->leftJoin('procedures', 'procedures.id', '=', 'doctor_procedures.procedure_id')
                ->where([['speciality_services.campaign_id',$request->campaign_id],['doctor_procedures.doctor_id',$request->doctor_id]])
                ->select(
                    'procedures.id as procedure_id',
                )
                ->get()->toArray();


                $response = $all_data->map(function($info) use ($confirm_doctor){

                    $procedure = $info->procedure;
                    $procedure = $procedure->toArray();
                    $info = $info->toArray();

                    $confirm_doctor = array_column($confirm_doctor,'procedure_id');

                    foreach ($confirm_doctor as $key) {
                        $search_procedure = array_search($key, array_column($procedure,'id'));
                        if (isset($search_procedure) && $search_procedure >-1) {
                            /* se crea llave con el fin que se detecte en todo el listado los procedimientos que posee el doctor
                            se debe retornar de nuevo toda la informacion de acuerdo al requeriemiento del front */
                            $info['procedure'][$search_procedure]['select_procedure'] = TRUE;
                            $info['select_speciality'] = TRUE;
                        }else{
                            $info['procedure'][$search_procedure]['select_procedure'] = FALSE;
                            $info['select_speciality'] = FALSE;
                        }
                    }
                    return $info;

                    });
            }else {
                $all_data = SpecialityService::campaignid($request->campaign_id)->with('procedure')->get();
                $response =  $all_data->map(function($info){
                    $info = $info->toArray();
                    $info['select_speciality'] = FALSE;
                    return $info;
                    });
            }
            return $this->successResponse($response);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN configureDoctorSpecialties  DEL CONTROLADOR  SpecialityServiceController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SSC0001',$th->getMessage(),400);

        }

    }
}
