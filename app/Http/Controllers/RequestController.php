<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\Request as modelRequest;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Campaign;
use App\Models\Type_request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ConfirmationsExport;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function __construct(Controller $controller)
    {
        $this->middleware('auth');
        $this->controller = $controller; //funciones generales
    }

    /** Crear una nueva solicitud
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @example {
     *   "user_id": 1,
     *   "doctor_id": 3,
     *   "type_request_id": 1,
     *   "parameter_id": 6,
     *   "novelty_date": "2022-12-21 8:00:00",
     *   "new_date": "2022-12-21  8:00:00",
     *   "schedule": "8:00:00"
     *   }
     * @link http://127.0.0.1:8007/api/public_portal/request/create
     * @return \Illuminate\Http\Response | Solicitud creada:
     */
    public function create_request(Request $request)
    {
        try {
            $validator = \Validator::make($request->all(), [
                'user_id'         => 'required',
                'doctor_id'       => 'required',
                'type_request_id' => 'required',
                'parameter_id'    => 'required',
                'novelty_date'    => 'required',
                'new_date'        => 'required',
                'schedule'        => 'required'
            ]);
            if ($validator->fails()) {
                return $this->errorResponse( 'Ups!...'.$validator->errors(),403);
            }else{
                //Verificando usuario y doctor
                $user_id     = User::whereId($request->user_id)->with("roles")->first();
                $campaign_id = $user_id->roles->first()->pivot->campaign_id;
                $doctor_id   = Doctor::whereId($request->doctor_id)->first();

                if (isset($user_id->id) &&  isset($doctor_id->id)) {
                    $response = modelRequest::create($request->all()  + ["campaign_id" => $campaign_id ] );
                }else{
                    return $this->errorResponse('¡Caramba!, no fue posible crear la nueva solicitud, por favor verifica la información e intentalo de nuevo',400);
                }
                return $this->successResponse('Solicitud creada: '.$response->id);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN create_request  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0001',$th->getMessage(),400);
        }


    }

    /**  Editar una solicitd
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request| PUT
     * @example {
     *   "request_id": 1,
     *   "doctor_id": 3,
     *   "type_request_id": 1,
     *   "parameter_id": 6,
     *   "novelty_date": "2022-12-21 8:00:00",
     *   "new_date": "2022-12-21  8:00:00",
     *   "schedule": "8:00:00"
     *   }
     * @link http://127.0.0.1:8007/api/public_portal/request/edit
     * @return \Illuminate\Http\Response

     */

    public function edit_request(Request $request)
    {
        try {
            $data = $request->all();
            $id = $data['request_id'];
            unset($data['request_id']);

            //Verificando registro
            $exist = modelRequest::whereId($id)->first();
            if (isset($exist->id)) {
                $exist->update($data);
            }else {
                return $this->errorResponse('¡Caramba!, no fue posible encontrar la solicitud, por favor verifica la información e intentalo de nuevo',400);
            }
            return $this->successResponse('Solicitud numero '. $id.'. Se ha editado');
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN edit_request  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0002',$th->getMessage(),400);


        }
    }

    /**  Eliminar solicitud
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |DELETE
     * @param  ?request_id=3
     * @link http://127.0.0.1:8007/api/public_portal/request/delete?request_id=3
     * @return \Illuminate\Http\Response | "Solicitud numero (id). Se ha eliminado"
     */

    public function delete_request(Request $request)
    {
        try {
            $id = $request->request_id;
            //Verificando registro
            $exist = modelRequest::whereId($id)->first();
            if (isset($exist->id)) {
                $exist->delete();
            }else {
                return $this->errorResponse('¡Caramba!, no fue posible encontrar la solicitud, por favor verifica la información e intentalo de nuevo',400);
            }
            return $this->successResponse('Solicitud numero '. $id.'. Se ha eliminado');
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN delete_request  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0003',$th->getMessage(),400);


        }
    }

    private function requestListFilter(Request $request){

        $isFilterDates = isset($request->date_start) && !is_null($request->date_start) && isset($request->date_end) && !is_null($request->date_end) ;
        $isAdmin       = User::whereId($request->user_id)
                                ->with("roles")
                                ->first()
                                ->roles
                                ->filter(function($item){
                                    return $item->name == "admin";
                                })
                                ->first()
                                ;


        $info          = modelRequest
                                ::with('doctor','type_request','parameter','user','assignedDoctor')
                                ->when( is_null($isAdmin) ,function($query) use($request){
                                    $query->userId($request->user_id);
                                })
                                ->when( $request->parameter_id , function($query) use ($request) {
                                    $query->where("parameter_id",$request->parameter_id);
                                })
                                ->when( $isFilterDates, function($query) use($request) {
                                    $date_start = Carbon::createFromFormat('Y-m-d', $request->date_start);
                                    $date_end = Carbon::createFromFormat('Y-m-d', $request->date_end);
                                    $query->whereBetween("created_at",[$date_start,$date_end]);
                                })
                                ->when( $request->medical_center_id , function($query) use ($request){
                                    $query->where("campaign_id",$request->medical_center_id);
                                } )
                                ->orderBy('id','DESC')
                                ->get();
                                ;

        return $info->map(function($raw){
            $medical_center = '';
            $doctor_name = '';

            if ($raw->campaign_id) {
                $medical_center = Campaign::whereId($raw->campaign_id)->withTrashed()->first();
                $medical_center = $medical_center->name;
            }

            if ($raw->doctor) {
                $doctor_name = $raw->doctor['first_name'].' '.$raw->doctor['last_name'];
            }else {
                //buscando el doctor en los registros eliminados
                $doctor =  Doctor::whereId($raw->doctor_id)->withTrashed()->get();
                $doctor_name = $doctor->first_name.' '.$doctor->last_name;
            }

            if ($raw->assignedDoctor != null) {
                $assigned_doctor_name = $raw->assignedDoctor['first_name'].' '.$raw->assignedDoctor['last_name'];
            }
            return [
                'id' => $raw->id,
                'doctor_id' => $raw->doctor_id,
                'request_date' => date_format($raw->created_at,"Y-m-d H:i:s") ,
                'medical_center' => $medical_center,
                'doctor_name' => $doctor_name,
                'type_request' =>$raw->type_request['name'],
                'novelty_date' => date_format(date_create($raw->novelty_date),"Y/m/d"),
                'state' =>$raw->parameter['name'],
                'observation' =>$raw->observation,
                'site' =>$raw->site,
                'new_date' => date_format(date_create($raw->new_date),"Y/m/d"),
                'schelude' => $raw->schedule,
                'schelude_reposition' => $raw->schelude_reposition,
                'request_response' => json_decode($raw->request_response),
                'assigned_doctor_name'  =>$assigned_doctor_name ?? null,
                'createdBy' => User::whereId($raw->user_id)->get()
            ];
        });
    }

    /**  lista de solicitudes
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |GET
     * @param  ?user_id=1
     * @link http://127.0.0.1:8007/api/public_portal/request/list?user_id=1
     * @return \Illuminate\Http\Response |
     * @example {
     *   "id": 2,
     *   "doctor_id": 6,
     *   "request_date": "2022-12-22T15:38:58.000000Z",
     *   "medical_center": '',
     *   "doctor_name": "NICOLAS ROBERTO JIMENEZ OSORNO (MARCACIONES)",
     *   "type_request": "Cierre de agenda",
     *   "novelty_date": "2022-12-22 08:00:00",
     *   "state": "Adulto sin Identificar"
     *   }
     */

    public function request_list(Request $request)
    {
        try {
            $page     = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;
            $response = $this->requestListFilter($request);
            $data     = $this->controller->paginateTwo($response, $per_page, $page);

            return $this->successResponse($data);

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN request_list  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0004',$th->getMessage(),400);


        }
    }

    public function requestListExcel(Request $request)
    {
        try {
            // return $this->requestListFilter($request);
            $response = $this->requestListFilter($request)->map( function($item){
                $result =  [
                    "Fecha solicitud"         => $item["request_date"],
                    "Solicitante"   => $item["createdBy"][0]->first_name.' '.$item["createdBy"][0]->last_name ?? '',
                    "Institución"   =>  $item["medical_center"],
                    "Doctor"         => $item["doctor_name"],
                    "Tipo"         => $item["type_request"],
                    "Fecha de novedad"         => $item["novelty_date"],
                    "Especialista"         => $item["assigned_doctor_name"],
                    "Reposición de agenda" => $item["schelude_reposition"],
                    "Nueva fecha"   => $item["new_date"],
                    "Horario"   => $item["schelude"],
                    "Sede de atención"  => $item["site"],
                    "Estado"         => $item["state"],
                    "Observaciones"         => $item["observation"],
                ];
                if( !is_null($item["request_response"])){
                    $result["Fecha respuesta"]            = date('d-m-Y', strtotime($item["request_response"]->response_date));
                    $result["Días respuesta"]             = $item["request_response"]->response_days;
                    $result["Pacientes afectados"]        = $item["request_response"]->affected_patients;
                    $result["Cancelado"]                  = $item["request_response"]->cancel;
                    $result["Reprogramado"]               = $item["request_response"]->reprogram;
                    $result["No ubicado"]                 = $item["request_response"]->location_number;
                    $result["Observaciones respuesta"]    = $item["request_response"]->observations;
                }
                else
                {
                    $result["Cancelado"]                  = null;
                    $result["Reprogramado"]               = null;
                    $result["Observaciones respuesta"]    = null;
                    $result["Fecha respuesta"]            = null;
                    $result["Días respuesta"]             = null;
                    $result["No ubicado"]                 = null;
                    $result["Pacientes afectados"]        = null;

                    $result["Fecha respuesta"]            = null;
                    $result["Días respuesta"]             = null;
                    $result["Pacientes afectados"]        = null;
                    $result["Cancelado"]                  = null;
                    $result["Reprogramado"]               = null;
                    $result["No ubicado"]                 = null;
                    $result["Observaciones respuesta"]    = null;
                }
                return $result;
            } );

            return Excel::download(new ConfirmationsExport($response->toArray() , array_keys($response->first())), 'reporte_de_solicitudes.xlsx');
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN request_list  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0004',$th->getMessage(),400);


        }
    }

    /**  Lista de tipos de solicitud
     * date 29/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |GET
     * @param  ?user_id=1
     * @link http://127.0.0.1:8007/api/public_portal/type_request
     * @return \Illuminate\Http\Response |
     * @example {
     *   "id": 2,
     *   "doctor_id": 6,
     *   "request_date": "2022-12-22T15:38:58.000000Z",
     *   "medical_center": '',
     *   "doctor_name": "NICOLAS ROBERTO JIMENEZ OSORNO (MARCACIONES)",
     *   "type_request": "Cierre de agenda",
     *   "novelty_date": "2022-12-22 08:00:00",
     *   "state": "Adulto sin Identificar"
     *   }
     */
    public function list_type_request()
    {
        try {
            $data = Type_request::all();

            return $this->successResponse($data);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN getListTypeRequest  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0005',$th->getMessage(),400);
        }

    }

    /**  Descarga de solicitud
     * date 11/01/2023
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |GET
     * @param  ?is_admin=true&date_start=2023-01-01&date_end=2023-01-01
     * @link http://127.0.0.1:8007/api/public_portal/request_downloand
     * @return \Illuminate\Http\Response |
     */

    public function request_downloand(Request $request)
    {
        try {
            $dateStart= date_format(date_create($request->date_start), 'Y-m-d');
            $dateEnd= date_format(date_create($request->date_end), 'Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateEnd . '+1 day'));

            if ($request->is_admin == TRUE) {
                $information = modelRequest::with('doctor','type_request','parameter')->get();
            } else {
                $information = modelRequest::where('user_id',$request->user_id)->with('doctor','type_request','parameter')->get();
            }

            $rows = [];

            foreach ($information as $info) {
                $first_name  = isset($info->doctor['first_name']) ?  $info->doctor['first_name'] : '';
                $last_name  = isset($info->doctor['last_name']) ?  $info->doctor['last_name'] : '';


                $row['date'] = $info->created_at;
                $row['medical_center'] =  $info->created_at; //pendiente
                $row['doctor_name'] = $first_name. ' ' .$last_name;
                $row['type_process'] = $info->type_request['name'];
                $row['novelty_date'] = $info->novelty_date;
                $row['status'] = $info->parameter['name'];
                array_push($rows, $row);
            }

            $titleHeaders = ['Fecha solicitud', 'Institución', 'Especialista', 'Tipo de proceso', 'Fecha de la novedad', 'Estado'];

            return Excel::download(new ConfirmationsExport($rows, $titleHeaders), 'reporte_de_solicitudes.xlsx');

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN request_downloand  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0005',$th->getMessage(),400);

        }
    }
}
