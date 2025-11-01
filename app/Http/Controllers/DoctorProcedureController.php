<?php

namespace App\Http\Controllers;

use App\Models\DoctorProcedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use  App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Doctor;
use App\Models\Procedure;
use Exception;
use Illuminate\Http\Response;

class DoctorProcedureController extends Controller
{
    public function __construct(Controller $controller)
    {
        $this->controller = $controller; //funciones generales
    }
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
            'doctor_id'         => 'required',
            'speciality_id'     => 'required',
            'procedure_id'      => 'required',
            'valor_cita'        => 'nullable'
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
                $datos = DoctorProcedure::find($id);
                $response = [
                    'id' => $datos->id,
                    'Doctor_id' => $datos->doctor_id,
                    'code' => $datos->doctor->code,
                    'full_name' => $datos->doctor->full_name,
                    'Procedure_id' => $datos->procedure_id,
                    'speciality_id' => $datos->speciality_id,
                    'Doctor' => $datos->doctor,
                    'speciality' => $datos->speciality,
                    'procedure' => $datos->procedure,
                    'valor_cita' => $datos->valor_cita,
                ];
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
            $doctorProcedure = DoctorProcedure::select(
                "doctor_procedures.*",
                "procedures.code"
            )->join("procedures", "procedures.id", "doctor_procedures.procedure_id")
            ->where('doctor_procedures.doctor_id', $user)->get();
            return $this->successResponse($doctorProcedure);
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
            'id'                 => 'required'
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
            $doctorProcedure = DoctorProcedure::select(
                'doctor_procedures.speciality_id',
                "speciality_services.code"
            )->join("speciality_services", "speciality_services.id", "doctor_procedures.speciality_id")
            ->where('doctor_id', $user)
            ->groupBy('speciality_id')->get();
            return $this->successResponse($doctorProcedure);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }



     /**  Administrar medicos
     * date 01/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?speciality=ortopedia&number_id=1018511653&procedure=ra
     * @link http://127.0.0.1:8007/api/admin/manageDoctors?speciality_id=3&number_id=1018511653&procedure_id=1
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

    public function manageDoctors(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            $campaign = Campaign::find(1);
            $doctors = Doctor::with(["procedures", "specialties"])
            ->select("doctors.*")
            ->leftJoin('doctor_procedures AS dp', 'dp.doctor_id', 'doctors.id')
            ->leftJoin('procedures AS p', 'dp.procedure_id', 'p.id')
            ->leftJoin('speciality_services AS ss', 'dp.speciality_id', 'ss.id')
            ->leftJoin('campaigns AS ca', 'ss.campaign_id', 'ca.id');

            if ($request->number_id) {
                $doctors = $doctors->where("doctors.code", $request->number_id);
            }

            if ($request->name) {
                $doctors = $doctors->where("doctors.full_name", "LIKE", "%$request->name%");
            }

            if ($request->speciality) {
                $doctors = $doctors->where("ss.id", $request->speciality);
            }

            $doctors = $doctors->distinct()->get()
            ->map(function ($doctor) use ($campaign) {
                $specialties = $doctor->specialties()->distinct();
                $procedures = $doctor->procedures()->distinct();
                return [
                    'doctor_name'=> $doctor->full_name,
                    'doctor_id'=> $doctor->id,
                    'code'=>$doctor->code,
                    'id_number'=>$doctor->code,
                    'medical_center' => $campaign->name ?? 'Sin asignar',
                    'medical_center_id' => $campaign->id,
                    'total_speciality' => $specialties->count(),
                    'doctor_speciality' => $specialties->pluck("name")->toArray(),
                    'total_test' => $procedures->count(),
                    'doctor_tests' =>  $procedures->pluck("name")->toArray(),
                ];
            });

            $data = $this->controller->paginateTwo($doctors, $per_page, $page);
            return $this->successResponse($data);
        } catch (\Throwable $th) {
            Log::error('FALLA EN LA FUNCIÓN manageDoctors  DEL CONTROLADOR  DoctorProcedureController:' . $th->getMessage());
            Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DPC0001',$th->getMessage(),400);


        }
    }

    /**  Asignar especialidadesde y examenes al medico
     * date 13/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  {
        *    "doctor_id":1,
        *    "procedure_ids":[30,25,30]
        *
        *}
     * @link http://127.0.0.1:8007/api/admin/saveSpecialtyExam
     * @return \Illuminate\Http\Response |
     */

    public function saveSpecialtyExamRelationship(Request $request)
    {
        try {
            if ($request->doctor_id && $request->procedure_ids) {

                //confimar que el doctor exista.
                $doctor = Doctor::whereId($request->doctor_id)->first();
                if (empty($doctor->id)) {
                    return $this->errorResponse('El medico indicado no se encuentra en nuestras bases, por favor verifica la información', 403);
                }else {
                    $data = $request->procedure_ids;
                    $procedure_ids= $request->procedure_ids;
                    $save = [];

                    foreach ($procedure_ids as $raw => $value) {
                        $procedure = Procedure::whereId($value)->first();

                        $save_info = ['doctor_id'=>$doctor->id, 'speciality_id'=>$procedure->speciality_id, 'procedure_id'=> $value];
                        array_push($save,$save_info);
                    }
                    //Verificando que los examanes indicados no se encuentren relacionados
                    $valid = DoctorProcedure::where('doctor_id',$request->doctor_id)
                    ->whereIn('procedure_id',$procedure_ids)
                    ->get();

                    if ($valid->count() == 0) {//guardando todas las especialidades
                        DoctorProcedure::insert($save);
                        return $this->successResponse('Las especialidades y examenes han sido asignadas correctamente a: '. $doctor->first_name.' '.$doctor->last_name);
                    }else {
                        $valid_procedure =  $valid->pluck('procedure_id')->toArray();
                        $diferent = array_diff($procedure_ids, $valid_procedure);

                        if (count($diferent) == 0) {
                            return $this->errorResponse('Las especialidades y examenes ya se encuentran asigadas a: '. $doctor->first_name.' '.$doctor->last_name, 403);
                        }else {
                            $new_save = []; //guardando las especialidades faltantes
                            foreach ($diferent as $raw => $value) {
                                $search = array_search($value,array_column($save, 'procedure_id'));
                                array_push($new_save,$save[$search]);
                            }
                            DoctorProcedure::insert($new_save);
                            return $this->successResponse('Las especialidades y examenes han sido asignadas correctamente a: '. $doctor->first_name.' '.$doctor->last_name);
                        }
                    }
                }
            }else {
                return $this->errorResponse('Por favor verifica la información enviada', 403);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN saveSpecialtyExamRelationship  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0003',$th->getMessage(),400);


        }
    }

    /**  Asignar especialidadesde y examenes al medico
     * date 15/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?doctor_id=3
     * @link http://127.0.0.1:8007/api/admin/assignedSpecialties?doctor_id=3
     * @return \Illuminate\Http\Response |
     * @example { "specialites": [
        *    {
        *        "id": 8,
        *        "name": "ONCOLOGIA",
        *        "campaign_id": 1,
        *        "template_id": 2,
        *        "campaign": {
        *            "id": 1,
        *            "name": "Clínica del Country"
        *        }
        *    }
        *],
        *"procedures": [
        *    {
        *        "id": 94,
        *        "name": "MAMOGRAFIA UNILATERAL",
        *        "speciality_id": 8,
        *        "duration": 20,
        *        "data": null,
        *        "observation": null,
        *        "path_preparation": null,
        *        "path_file_name": null,
        *        "examenOld_id": 1340
        *    },]
        *"medical_center": [
        *    {
        *        "id": 1,
        *        "name": "Clínica del Country"
        *    }
        *]
        *}
     */
    public function assignedSpecialties(Request $request)
    {
        try {
            if ($request->doctor_id != '') {
                $info = DoctorProcedure::where('doctor_id',$request->doctor_id)->get()->toArray();

                $specialites = [];
                $procedures = [];
                $medical_center = [];

                foreach ($info as $key => $value) {
                    if (isset($value['speciality_service'])) {
                        array_push($specialites,$value['speciality_service']);
                        if (isset($value['speciality_service']['campaign'])) {
                            array_push($medical_center,$value['speciality_service']['campaign']);
                        }
                    }
                    if (isset($value['procedure'])) {
                        unset($value['procedure']['speciality_service']);
                        array_push($procedures,$value['procedure']);
                    }
                }

                $response = [
                    'specialites' =>$this->controller->unique_multidim_array($specialites,'id'),
                    'procedures' =>$this->controller->unique_multidim_array($procedures,'id'),
                    'medical_center' => $this->controller->unique_multidim_array($medical_center,'id')
                ];
                return $this->successResponse($response);
            }else {
                return $this->errorResponse('Por favor verifica la información enviada', 403);
            }

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN assignedSpecialties  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0004',$th->getMessage(),400);

        }
    }

        /**  Asignar especialidadesde y examenes al medico
     * date 15/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?doctor_id=4&medical_center_id=3&flag=speciality
     * @link http://127.0.0.1:8007/api/admin/assignedSpecialtiesByCampaing?doctor_id=4&medical_center_id=3&flag=speciality
     * @return \Illuminate\Http\Response |
     * @example {
       * "id": 26,
       * "name": "GINECOLOGIA",
       * "campaign_id": 2,
       * "template_id": 6,
       * "campaign": {
       *     "id": 2,
       *     "name": "Clínica la Colina"
       * }
       * }
     */
    public function assignedSpecialtiesByCampaing(Request $request)
    {
        try {
            if ($request->doctor_id != '' && $request->medical_center_id != '') {

                $info = DoctorProcedure::get_specialties_by_campaing($request);
                $response = [];

                if ($request->flag == 'speciality') {
                    foreach ($info as $key => $value) {
                        if (isset($value['speciality_service'])) {
                            array_push($response,$value['speciality_service']);
                        }
                    }
                }else {
                    foreach ($info as $key => $value) {
                        if (isset($value['procedure'])) {
                            unset($value['procedure']['speciality_service']);
                            $value['procedure']['doctor_procedure_id'] = $value['id'];
                            array_push($response, $value['procedure']);
                        }
                    }
                }
                $response = $this->controller->unique_multidim_array($response,'id');
                return $this->successResponse($response);
            }else {
                return $this->errorResponse('Por favor verifica la información enviada', 403);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN assignedSpecialties  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0005',$th->getMessage(),400);
        }
    }

    public function getPrice(Request $request)
    {
        try {
            //agreement_type tipo de convenio
            $tipoResponsable = strtoupper(trim($request->input('agreement_type')));

            if ($tipoResponsable !== '17913') {
                return response()->json([
                    'price' => 0
                ], Response::HTTP_OK);
            }

            $procedures = is_array($request->procedures)
                ? $request->procedures
                : json_decode($request->procedures);

            $price = DoctorProcedure::specialtyFilter($request->specialty_id)
                ->where('doctor_id', $request->doctor_id)
                ->whereIn('procedure_id', $procedures)
                ->get(['valor_cita AS price'])
                ->reduce(function ($totalPrice, $procedure) {
                    return $totalPrice + (int) ($procedure->price ?? 0);
                }, 0);

            return response()->json(compact('price'), Response::HTTP_OK);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error al consultar los precios de exámenes.',
                'error' => $e->getMessage(),
                'status_code' => Response::HTTP_INTERNAL_SERVER_ERROR
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
