<?php

namespace App\Http\Controllers;

use App\Models\DoctorProcedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use  App\Http\Controllers\Controller;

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



     /**  Administrar medicos
     * date 01/12/2022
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

    public function manageDoctors(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            //información de acuerdo a los filtros
            $data = DoctorProcedure::with(['doctor' => function ($query) {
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


            $response =[];
            //recorriendo la información para retornarla de acuerdo a las necesidades del front
            for ($i=0; $i < count($data); $i++) {

                $doctor_tests = [];
                $doctor_speciality = [];

                if (isset($data[$i+1]) && $data[$i+1]['doctor_id'] == $data[$i]['doctor_id']) {

                    //reduciendo información a mostrar
                    $procedure = [
                        'id'=> $data[$i]['procedure']['id'],
                        'name'=> $data[$i]['procedure']['name']
                    ];
                    $speciality = [
                        'id'=> $data[$i]['speciality_service']['id'],
                        'name'=> $data[$i]['speciality_service']['name']
                    ];
                    array_push($doctor_tests,$procedure );
                    array_push($doctor_speciality,$speciality);
                }else {
                   //reduciendo información a mostrar
                   $procedure = [
                    'id'=> $data[$i]['procedure']['id'],
                    'name'=> $data[$i]['procedure']['name']
                    ];
                    $speciality = [
                        'id'=> $data[$i]['speciality_service']['id'],
                        'name'=> $data[$i]['speciality_service']['name']
                    ];
                    array_push($doctor_tests,$procedure );
                    array_push($doctor_speciality,$speciality);
                }

                $info = [
                    'doctor_name'=> $data[$i]['doctor']['first_name'].' '.$data[$i]['doctor']['last_name'] ?? '',
                    'doctor_id'=> $data[$i]['doctor']['id'] ?? '',
                    'id_number'=> $data[$i]['doctor']['identification'] ?? '',
                    'medical_center' => $data[$i]['speciality_service']['campaign']['name'] ?? '',
                    'medical_center_id' => $data[$i]['speciality_service']['campaign']['id'] ?? '',
                    'total_speciality' => count($doctor_speciality ),
                    'doctor_speciality' => $doctor_speciality,
                    'total_test' => count($doctor_tests ),
                    'doctor_tests' => $doctor_tests,
                ];

                array_push($response,$info);
            }

            //Paginador con Paginator crado en el controlador general en caso de tener errores con Eloquent ($items, $perPage = 5, $page = null, $options = [],$total_items = null)
            $data = $this->controller->paginateTwo($response, $per_page, $page,[]);
            return $this->successResponse($data);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN scheduledMedicalStates  DEL CONTROLADOR  ScheduleController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_SHC0002',$th->getMessage(),400);


        }
    }

}
