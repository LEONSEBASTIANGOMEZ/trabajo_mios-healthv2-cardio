<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;
class DoctorScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(DoctorSchedule::all());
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
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'doctor_id'            => 'required',
            'speciality_id'      => 'required',
            'consulting_room_id' => 'required',
            'data'               => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                $DoctorSchedule = DoctorSchedule::where([
                    ['data->day', $request->data['day']],
                    ['consulting_room_id', $request->consulting_room_id]
                ])->get();
                if (sizeof($DoctorSchedule)) {
                    $start  = strtotime($request->data['start']);
                    $end    = strtotime($request->data['end']);
                    foreach ($DoctorSchedule as $value) {
                        $register_start = strtotime($value->data['start']);
                        $register_end   = strtotime($value->data['end']);
                        if (($value->doctor_id != $request->doctor_id) &&   ((($start >= $register_start) && ($start < $register_end)) || (($register_start >= $start) && ($register_start < $end)))) {
                            return $this->errorResponse("El horario " . $request->data['start'] . " - " . $request->data['end'] . "en el consultorio #" . $request->consulting_room_id . " ya se encuentra ocupado", 413);
                        }
                    }
                };
                $data = DoctorSchedule::create($request->all());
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
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (DoctorSchedule::find($id)) {
                $response = DoctorSchedule::find($id);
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
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorSchedule $DoctorSchedule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'                 => 'required',
            'doctor_id'            => 'required',
            'speciality_id'      => 'required',
            'consulting_room_id' => 'required',
            'preferent'          => 'required',
            'data'               => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                DoctorSchedule::where('id', $request->id)->update($request->all());
                $response = DoctorSchedule::where('id', $request->id);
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
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule  $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (DoctorSchedule::find($id)) {
                DoctorSchedule::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (DoctorSchedule::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorSchedule $DoctorSchedule
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (DoctorSchedule::onlyTrashed()->find($id)) {
                DoctorSchedule::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (DoctorSchedule::find($id)) {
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
            return $this->successResponse(DoctorSchedule::paginate($per_page), $per_page);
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
            return $this->successResponse(DoctorSchedule::where('consulting_room_id', $consultingRoom)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.' , 500);
        }
    }


        /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function doctorScheduleByDoctor($doctor_id)
    {
        try {
            return $this->successResponse(DoctorSchedule::where('doctor_id', $doctor_id)->get());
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
    public function doctorScheduleBySpecialityDoctor($speciality_id,$doctor_id)
    {
        try {
            return $this->successResponse(DoctorSchedule::where('speciality_id', $speciality_id)->where('doctor_id', $doctor_id)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }




}
