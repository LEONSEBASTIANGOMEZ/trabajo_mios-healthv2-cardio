<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\Request as modelRequest;
use App\Models\User;
use App\Models\Doctor;


class RequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Crear una nueva solicitud
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @example {
       * "user_id": 26,
       * "doctor_id": 3,
       * "type_request_id": 2,
       * "parameter_id": 6,
       * "novelty_date": "20/12/2022",
       * "new_date": "21/12/2022",
       * "schedule": "8:00:00",
       * }
     * @link http://127.0.0.1:8007/api/admin/assignedSpecialtiesByCampaing?doctor_id=4&medical_center_id=3&flag=speciality
     * @return \Illuminate\Http\Response | Solicitud creada:
     */
    public function create_request(Request $request)
    {
        try {
            $validator = \Validator::make($request->all(), [
                'user_id' => 'required',
                'doctor_id' => 'required',
                'type_request_id' => 'required',
                'parameter_id' => 'required',
                'novelty_date' => 'required',
                'new_date' => 'required',
                'schedule' => 'required'
            ]);
            if ($validator->fails()) {
                return $this->errorResponse( 'Ups!...'.$validator->errors(),403);
            }else{
                //Verificando usuario y doctor
                $user_id = User::whereId($request->user_id)->first();
                $doctor_id = Doctor::whereId($request->doctor_id)->first();

                if (isset($user_id->id) &&  isset($doctor_id->id)) {
                    $response = modelRequest::create($request->all());
                }else{
                    return $this->errorResponse('¡Caramba!, no fue posible crear la nueva, por favor verifica la información e intentalo de nuevo',400);
                }
                return $this->successResponse('Solicitud creada: '.$response->id);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN create_request  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0001',$th->getMessage(),400);
        }


    }

    /**  Asignar especialidadesde y examenes al medico
     * date 21/12/2022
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

    public function edit_request(Request $request)
    {
        try {
            $data = $request->all();
            $id = $data['request_id'];
            unset($data['request_id']);

            //Verificando registro
            $exist = modelRequest::hereId($id)->first();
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

    /**  Asignar especialidadesde y examenes al medico
     * date 21/12/2022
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

    public function delete_request(Request $request)
    {
        try {
            $id = $request->request_id;
            //Verificando registro
            $exist = modelRequest::hereId($id)->first();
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

    /**  Asignar especialidadesde y examenes al medico
     * date 21/12/2022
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

    public function request_list(Request $request)
    {
        try {
            return 'Hola';
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN request_list  DEL CONTROLADOR  RequestController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_RC0004',$th->getMessage(),400);


        }
    }
}
