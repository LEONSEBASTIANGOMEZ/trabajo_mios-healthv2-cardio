<?php

namespace App\Http\Controllers;

use App\Models\DoctorProcedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use  App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Procedure;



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

            //información de acuerdo a los filtros
            $valid_info = DoctorProcedure::get_info_filter($request);
            $data = $valid_info['data'];
            $response =[];

            //recorriendo la información para retornarla de acuerdo a las necesidades del front
            for ($i=0; $i < count($data); $i++) {
                $valid = collect($data);

                if (isset($data[$i+1])) {
                    /**
                     * Comparo las posición respecto al doctor_id
                     * esta comparación esta daba por la cantidad de examenes y especialidades que puede tener un doctor
                     */
                    if ($data[$i+1]['doctor_id'] == $data[$i]['doctor_id'] && $data[$i+1]['procedure_id'] != $data[$i]['procedure_id']) {

                        $resp =  $this->orderDataManageDoctors($data,$valid,$i); //Se crea nueva función la cual organiza la información
                        array_push($response,current($resp));

                    }elseif ($data[$i+1]['doctor_id'] != $data[$i]['doctor_id']){

                        $resp =  $this->orderDataManageDoctors($data,$valid,$i+1);//Se crea nueva función la cual organiza la información
                        array_push($response,current($resp));
                    }

                }else {
                    $resp =  $this->orderDataManageDoctors($data,$valid,$i);//Se crea nueva función la cual organiza la información
                    array_push($response,current($resp));
                }
            }
            $response = $this->controller->unique_multidim_array($response,'doctor_id'); //Confirmo que no lleguen valores duplicados por el id del doctor

            //doctor_id=&medical_center_id=&speciality=&number_id=&procedure=&page=1&per_page=5
            if (isset($request->number_id) && $request->number_id != 'todos' || $request->number_id == 'todos' && $request->name == '') {
                //Agregando a los medicos nuevos que no tengan procedimientos asignados
                $add_new_doctors = DoctorProcedure::get_new_doctors($request);

                foreach ($add_new_doctors as $key => $doctor) {
                    if (isset($request->number_id) && $request->number_id != 'todos') {
                        if ($doctor['id_number'] == $request->number_id) {
                            array_unshift($response,$doctor);
                        }
                    }elseif ($request->number_id == 'todos' && empty($request->medical_center_id) && empty($request->speciality) && empty($request->procedure)) {
                        array_unshift($response,$doctor);
                    }
                }
            }

            //Paginador con Paginator crado en el controlador general en caso de tener errores con Eloquent ($items, $perPage = 5, $page = null, $options = [],$total_items = null)
            $data = $this->controller->paginateTwo($response, $per_page, $page,[],$valid_info['total_items']);
            return $this->successResponse($data);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN manageDoctors  DEL CONTROLADOR  DoctorProcedureController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DPC0001',$th->getMessage(),400);


        }
    }
    /**
     * Ordenando y filtrando información con el fin de entregarla de acuerdo a las necesidades del front
     */
    private function orderDataManageDoctors($data,$valid,$i)
    {
        $response =[];
        $doctor_tests = [];
        $doctor_speciality = [];

        $more = $valid->where('doctor_id',$data[$i]['doctor_id']);
        $exist = array_search($data[$i]['doctor_id'],array_column($response,'doctor_id'));
        if ($more->count() > 0) {
            $speciality = [];
            /**
             * Itero el total de la información extra que existe, para tomar el nombre de todos los procedimientos
             */
            foreach ($more as $key => $value) {
                $procedure = [
                    'id'=> isset($data[$key]['procedure'])? $data[$key]['procedure']['id']:'',
                    'name'=> isset($data[$key]['procedure'])? $data[$key]['procedure']['name']:''
                ];
                $specialites = [
                    'id'=> isset($data[$key]['speciality_service'])? $data[$key]['speciality_service']['id']:'',
                    'name'=> isset($data[$key]['speciality_service'])?  $data[$key]['speciality_service']['name']:''
                ];
                array_push($doctor_tests,$procedure );
                array_push($speciality,$specialites);
            }
            $speciality = $this->controller->unique_multidim_array($speciality,'id');
            array_push($doctor_speciality,$speciality);
        }
        if(empty($exist)){
            /**
             * arreglo de acuerdo a las llaves que requiere el front
             */
            $total_speciality = (array) current($doctor_speciality);
            if ($data[$i]['doctor']!= '') {
                $info = [
                    'doctor_name'=> $data[$i]['doctor']['first_name'].' '.$data[$i]['doctor']['last_name'] ?? '',
                    'doctor_id'=> $data[$i]['doctor']['id'] ?? '',
                    'id_number'=> $data[$i]['doctor']['identification'] ?? '',
                    'medical_center' => $data[$i]['speciality_service']['campaign']['name'] ?? 'Sin asignar',
                    'medical_center_id' => $data[$i]['speciality_service']['campaign']['id'] ?? 'Sin asignar',
                    'total_speciality' => count($total_speciality) ,
                    'doctor_speciality' => current($doctor_speciality),
                    'total_test' => count($doctor_tests ),
                    'doctor_tests' => $doctor_tests,
                ];
                array_push($response,$info);
            }
        }

        return $response;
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
                            array_push($response,$value['procedure']);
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

}
