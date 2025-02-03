<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\DoctorProcedure;
use App\Models\SpecialityService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            return $this->successResponse(Doctor::all());
        } catch (\Throwable $th) {
            Log::info('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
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
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $rules = [
            // 'first_name' => 'required',
            // 'last_name' => 'required',
            // 'email' => 'required',
            // 'identification' => 'required',
            'code' => 'required',
            'full_name' => 'required',

        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 403);
            } else {
                $data = $request->all();
                $agreements = $request->agreement_type_ids;
                // $data['password'] = Hash::make($request->identification);
                //confirmando si el code ya esta en uso
                $valid = Doctor::where('code',$data['code'])->get();

                if ($valid->count() > 0) {
                    return $this->errorResponse('El codigo registrado ya se encuentra en uso, por favor valida la información', 403);

                }

                $create = Doctor::create($data);


                /** actualiza registros en la tabla pivot con resourses */
                $create->agreement()->sync($agreements);

                return $this->successResponse('Nuevo usuario creado '.$create->id);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN store  DEL CONTROLADOR  DoctorController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DC0001',$th->getMessage(),400);
        }

    }



    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (Doctor::find($id)) {
                $response = Doctor::with('agreement')->find($id);

                $resourses = $response->agreement;
                $data_re = [];

                foreach ($resourses as $value) {
                    $data_re[] = $value->id;
                }

                $data = [
                    "id"            =>  $response->id,
                    "full_name"     =>  $response->full_name,
                    "code"          =>  $response->code,
                    "agreement_type_ids" => $data_re
                ];

                return $this->successResponse($data, $id);
            } else {
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            Log::info('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado.', 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function edit(Doctor $Doctor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {
            $doctor = Doctor::whereId($request->doctor_id)->first();
            if (isset($doctor) && $doctor->count() >0) {
                $agreements = $request->update_data['agreement_type_ids'];
                $doctor->update($request->update_data);
                /** actualiza registros en la tabla pivot con resourses */
                $doctor->agreement()->sync($agreements);
            }else {
                return $this->errorResponse('Por favor verifica, no logramos encontrar al medico', 403);
            }
            return $this->successResponse("Recurso editado satisfactoriamente");

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN update  DEL CONTROLADOR  DoctorController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_DC0002',$th->getMessage(),400);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Doctor::find($id)) {
                Doctor::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Doctor::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Doctor::onlyTrashed()->find($id)) {
                Doctor::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Doctor::find($id)) {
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
            return $this->successResponse(Doctor::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(Doctor::orderBy('first_name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(Doctor::where('first_name', 'like', '%' . $filter . '%')
                    ->orWhere('last_name', 'like', '%' . $filter . '%')
                    ->orWhere('identification', 'like', '%' . $filter . '%')
                    ->orWhere('email', 'like', '%' . $filter . '%')
                    ->orderBy('first_name', 'asc')
                    ->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }





    /**
     * Display a listing of the resource by consultingRoom.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/02
     * @return \Illuminate\Http\Response
     */
    public function doctorByConsultingRoom($consultingRoom)
    {
        try {
            return $this->successResponse(Doctor::where('consulting_room_id', $consultingRoom)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function doctorByUser($user)
    {
        try {
            return $this->successResponse(Doctor::where('id', $user)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by procedure.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/16
     * @return \Illuminate\Http\Response
     */
    public function doctorByProcedure($specialty, $agreement, Request $request)
    {
        try {
            $input = $request->all();
            $input['procedure'] = gettype($input['procedure'] == "string") ? json_decode($input['procedure']) :  $input['procedure'];
            $validator = Validator::make($input, [
                'procedure' => 'required|array',
                'procedure.*' => 'numeric|exists:procedures,id',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse(implode(", ", $validator->errors()->all()), 400);
            }
            $doctor = Doctor::select(
                'doctors.id',
                DB::raw('GROUP_CONCAT(doctor_procedures.id) as ids'),
                DB::raw('GROUP_CONCAT(doctor_procedures.procedure_id) as procedure_ids'),
                'doctors.code',
                'doctors.full_name',
                DB::raw('SUM(doctor_procedures.valor_cita) as valor_cita')
            )->distinct()
            ->join('doctor_procedures', 'doctors.id', 'doctor_procedures.doctor_id')
            ->leftjoin('doctor_resourse','doctor_procedures.doctor_id', 'doctor_resourse.doctor_id')
            ->where('doctor_resourse.agreement_type', $agreement)
            ->where('doctor_procedures.speciality_id', $specialty)
            ->whereIn('doctor_procedures.procedure_id', $input['procedure']);
            if ($request->company) {
                $doctor = $doctor->leftJoin("company_doctor", "company_doctor.id_doctor", "doctor_procedures.doctor_id")
                ->where("company_doctor.id_company", $input['company']);
            }
            $doctor = $doctor->groupBy("doctors.id")->orderBy("doctors.full_name")
            ->get()->filter(function ($doctor) use ($input) {
                $procedures = explode(",", $doctor->procedure_ids);
                unset($doctor->procedure_ids);
                $diff = array_diff($procedures, $input['procedure']);
                return !$diff;
            });
            return $this->successResponse($doctor);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function doctorByCodeProcedure($code_procedure)
    {
        try {
            $doctorProcedure = Procedure::where ('code', $code_procedure)->first();
            $procedure = DoctorProcedure::where('procedure_id', $doctorProcedure->id)->get();
            $resp = [];
            foreach ($procedure as $key => $info) {
                if ($info->doctor != null) {
                    $info->path_file_name = $info->procedure['path_file_name'] ?? NULL;
                    $info->observation = $info->procedure['observation'] ?? NULL;
                    $info->path_preparation = $info->procedure['path_preparation'] != null  ? env('APP_URL').Storage::url($info->procedure['path_preparation']) : NULL ;
                    array_push($resp,  $info);
                }
            }
            return $this->successResponse($resp);

        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by procedure.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function doctorBySpeciality($speciality)
    {
        try {
            //$Procedure = Procedure::find($speciality);
            //return $this->successResponse(Doctor::select('user_id', 'speciality_id')->where('speciality_id', $speciality)->distinct()->get());
            return $this->successResponse(DoctorProcedure::select('doctor_id', 'speciality_id')->where('speciality_id', $speciality)->distinct()->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function byCriterion(Request $request)
    {
        $rules = [
            'criterion' => 'required',
            'value' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $response = Doctor::where($request->criterion, $request->value)->get();
                return $this->successResponse($response);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar crear el recurso. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);
        }
    }

    public function doctorByCampaign($campaignId) {

        $specilityIds = SpecialityService::where('campaign_id',$campaignId)->get()->pluck('id');
        $doctors = DoctorProcedure::select('doctor_id', 'speciality_id')->whereIn('speciality_id',$specilityIds)->distinct()->pluck('doctor_id');

        $response = Doctor::whereIn('id', $doctors)->orderBy('first_name','ASC')->get();

        return $this->successResponse($response);

    }

        /**
     * Display a listing of the resource by procedure.
     * @author:  Javier Castañeda
     * Fecha creación:  2023/02/10
     * @return \Illuminate\Http\Response
     */
    public function doctorByProcedureMultiple(Request $procedure)
    {
        try {
            $procedure = DoctorProcedure::whereIn('procedure_id', $procedure)->get();
            $resp = [];
            foreach ($procedure as $key => $info) {
                if ($info->doctor != null) {
                    $info->code = $info->doctor['code'] ?? NULL;
                    $info->full_name = $info->doctor['full_name'] ?? NULL;
                    $info->path_file_name = $info->procedure['path_file_name'] ?? NULL;
                    $info->observation = $info->procedure['observation'] ?? NULL;
                    $info->observation = $info->procedure['observation'] ?? NULL;
                    $info->path_preparation = $info->procedure['path_preparation'] != null  ? env('APP_URL').Storage::url($info->procedure['path_preparation']) : NULL ;
                    array_push($resp,  $info);
                }
            }
            return $this->successResponse($resp);

        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

}
