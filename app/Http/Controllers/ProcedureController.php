<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use  App\Http\Controllers\Controller;

class ProcedureController extends Controller
{
    public function __construct(Controller $controller)
    {
        $this->controller = $controller; //funciones generales
    }
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            return $this->successResponse(Procedure::orderBy('name', 'asc')->get());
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
        $rules = [
            'name'          => 'required',
            'speciality_id' => 'required',
            'duration'      => 'required',
            'medical_center_id' => 'required',
            'code' => 'required',
            'cups' => 'required',
            'concepto_facturacion' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            }else {
                //Verificación en caso de uso externo
                $confirm_speciality = SpecialityService::whereId($request->speciality_id)->first();
                if (empty($confirm_speciality)) {
                    return $this->errorResponse('Por favor verifica la especialidad, no logramos encontrarla', 403);
                }elseif (isset($confirm_speciality->campaign_id) &&  $confirm_speciality->campaign_id !=  $request->medical_center_id) {
                    return $this->errorResponse('La especialidad indicada no se encuentra en el centro medico seleccionado.', 403);
                }
                //Guardando archivo.
                $files = $_FILES;
                $data = [
                    'name'          => $request->name,
                    'code'          => $request->code,
                    'speciality_id' => $request->speciality_id,
                    'duration'      => $request->duration,
                    'observation'      => $request->observation ?? null,
                    'cups'      => $request->cups ?? '00',
                    'concepto_facturacion'      => $request->concepto_facturacion ?? '00'
                ];


                $new  = Procedure::create($data);

                if (count($files)>0) {

                    $fileResult = $this->controller->saveFileInStorageNative(
                        "procedures/preparations/procedure_$new->id/",
                        $files['file']
                    );
                    Procedure::whereId($new->id)->update([
                        'path_preparation'=> str_replace("//","/",$fileResult->fullPath),
                        'path_file_name'=> $files['file']['name']
                    ]);

                }

                return $this->successResponse('El examen '.$new->name.' se ha creado correctamente');

            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN store  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_PC0002',$th->getMessage(),400);

        }
    }

    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $procedure = Procedure::find($id);
            if ($procedure) {
                $minutes = $procedure->duration;
                $hours = floor($minutes / 60); 
                $minutes = $minutes % 60; 
                $duration_show = sprintf("%02d:%02d", $hours, $minutes); 

                $procedure->duration = $duration_show;
    
                return $this->successResponse($procedure, $id);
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
     *
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function edit(Procedure $procedure)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {
            $confirm_procedure = Procedure::whereId($request->id)->first();
            if ($confirm_procedure) {
                $name = $confirm_procedure->name  ;
                //Guardando archivo.
                $files = $_FILES;

                if (count($files)>0) {

                    $fileResult = $this->controller->saveFileInStorageNative(
                        "procedures/preparations/procedure_$confirm_procedure->id/",
                        $files['file']
                    );
                    $confirm_procedure->path_preparation = $fileResult->fullPath ?  str_replace("//","/",$fileResult->fullPath) : $confirm_procedure->path_preparation ;
                    $confirm_procedure->path_file_name =$files['file']['name'] ? $files['file']['name'] : $confirm_procedure->path_file_name ;

                }
                $confirm_procedure->speciality_id = $request->speciality_id ? $request->speciality_id  : $confirm_procedure->speciality_id ;
                $confirm_procedure->duration      = $request->duration ? $request->duration  : $confirm_procedure->duration ;
                $confirm_procedure->observation   = $request->observation ? $request->observation  : $confirm_procedure->observation ;
                $confirm_procedure->name          = $request->name ? $request->name  : $confirm_procedure->name ;
                $confirm_procedure->code          = $request->code ? $request->code  : $confirm_procedure->code ;
                $confirm_procedure->cups          = $request->cups ? $request->cups  : $confirm_procedure->cups ;
                $confirm_procedure->concepto_facturacion          = $request->concepto_facturacion ? $request->concepto_facturacion  : $confirm_procedure->concepto_facturacion ;
                $confirm_procedure->save();

                return $this->successResponse("Examen:  {$name}, se ha actualizado correctamente");

            }else {
                return $this->errorResponse('No se encuentra el examen, por favor verifica', 403);
            }

        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN update  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_PC0003',$th->getMessage(),400);

        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Procedure::find($id)) {
                Procedure::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Procedure::onlyTrashed()->find($id)) {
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
     * @param  \App\Models\Procedure  $Procedure
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Procedure::onlyTrashed()->find($id)) {
                Procedure::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Procedure::find($id)) {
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
            return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource by speciality.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/16
     * @return \Illuminate\Http\Response
     */
    public function procedureBySpeciality($speciality)
    {
        try {
            return $this->successResponse(Procedure::where('speciality_id', $speciality)->orderBy('name', 'asc')->get()
            ->map(function ($procedure){
                $minutes = $procedure->duration;
                $hours = floor($minutes / 60);
                $minutes = $minutes % 60;
                $procedure->duration = sprintf("%02d:%02d", $hours, $minutes);
                return $procedure;
            }));
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function procedureByCodeSpeciality($code_speciality)
    {
        try {
            $speciality= specialityService::where('code', $code_speciality)->first();
            return $this->successResponse(Procedure::where('speciality_id', $speciality->id)->orderBy('name', 'asc')->get());

        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function procedureByCampaign($campaign){
        try {
            $specialities = SpecialityService::where('campaign_id',$campaign)->get()->pluck('id');

            return $this->successResponse(Procedure::whereIn('speciality_id', $specialities)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/27
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(Procedure::where('name', 'like', '%' . $filter . '%')
                    ->orWhereHas('speciality_service', function ($query) use ($filter) {
                        return $query->where('name', 'like', '%' . $filter . '%');
                    })
                    ->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

     /**  Lista de administración de examenes
     * date 05/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request
     * @param  ?duration=30&procedure_id=1&speciality_name=VUL&medical_center_id=1
     * @link http://127.0.0.1:8007/api/admin/manageProcedures
     * @return \Illuminate\Http\Response |
     * @example {
        *    "id": 467,
        *    "name": "DOPPLER ESCROTAL",
        *    "medical_center_name": "Clínica la Colina",
        *    "medical_center_id": 2,
        *    "speciality_service_name": "RADIOLOGIA",
        *    "speciality_service_id": 42,
        *    "duration": 30
        *}
     */

    public function listAdminProcedure(Request $request)
    {
        try {
            $page = $request->page == null ? 1 : $request->page;
            $per_page = $request->per_page == null ? 5 : $request->per_page;

            //información de acuerdo a los filtros
            $data = Procedure::get_list_procedures($request);
            $response = $this->controller->paginateTwo($data, $per_page, $page);
            return $this->successResponse($response);
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN listAdminProcedure  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_PC0001',$th->getMessage(),400);

        }

    }
}
