<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use  App\Http\Controllers\Controller;
use App\Models\ProcedureSpecialityService;
use Exception;
use Illuminate\Http\Response;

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
     *
     * Fecha actualización:  2025/01/09
     * Descripción: Este método ha sido actualizado por @author: Neyder Martinez para manejar la relación de muchos a muchos entre
     * Procedimiento y Especialidades. Ahora, al guardar un procedimiento, se puede asociar uno o más
     * registros de especialidades a través de la tabla pivote `procedure_speciality_services`.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $specialities = trim($request['specialities'], '"');
        $specialitiesArray = json_decode($specialities);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->errorResponse('El formato de especialidades no es válido.', 400);
        }

        $request->merge(['specialities' => $specialitiesArray]);

        $rules = [
            'name'          => 'required',
            'specialities'       => 'required|array',
            'specialities.*'     => 'exists:speciality_services,id',
            'medical_center_id' => 'required',
            'code' => 'required|unique:procedures,code',
            'cups' => 'required',
            'procedure_type' => 'required|exists:resources,id'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            }


            // Verificar si el centro médico está asociado a las especialidades
            foreach ($request->specialities as $specialityId) {
                $confirmSpeciality = SpecialityService::whereId($specialityId)->first();

                if (!$confirmSpeciality) {
                    return $this->errorResponse('Por favor verifica la especialidad, no logramos encontrarla', 403);
                } elseif (isset($confirmSpeciality->campaign_id) && $confirmSpeciality->campaign_id != $request->medical_center_id) {
                    return $this->errorResponse('La especialidad indicada no se encuentra en el centro médico seleccionado.', 403);
                }
            }

            // Crear el procedimiento
            $data = [
                'name'  => $request->name,
                'code'  => $request->code,
                'cups'  => $request->cups ?? '00',
                'procedure_type' => $request->procedure_type
            ];

            $newProcedure = Procedure::create($data);

            if ($newProcedure) {
                // Guardar las especialidades en la tabla pivote
                $newProcedure->procedure_speciality_services()->sync(
                    collect($request->specialities)->mapWithKeys(function ($speciality) {
                        return [$speciality => [
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]];
                    })->toArray()
                );
            } else {
                return $this->errorResponse('No se pudo crear el Examen', 400);
            }
            // // Guardar las especialidades en la tabla pivote
            // $newProcedure->procedure_speciality_services()->sync($request->specialities);


            // Manejo de archivos
            $files = $_FILES;
            if (count($files) > 0) {
                $fileResult = $this->controller->saveFileInStorageNative(
                    "procedures/preparations/procedure_$newProcedure->id/",
                    $files['file']
                );

                $newProcedure->update([
                    'path_preparation' => str_replace("//", "/", $fileResult->fullPath),
                    'path_file_name'   => $files['file']['name'],
                ]);
            }

            return $this->successResponse('El examen '.$newProcedure->name.' se ha creado correctamente');

        } catch (\Throwable $th) {
            Log::error('FALLA EN LA FUNCIÓN store  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            Log::error($th);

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
            if (Procedure::find($id)) {
                $response = Procedure::find($id);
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
     *
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function saveSpecialtyProcedures(Request $request)
    {
        try {
            collect($request->specialty_procedures)->each(function ($specialtyProcedureData) {
                $specialtyProcedure = ProcedureSpecialityService::find($specialtyProcedureData["id"]);
                $specialtyProcedure->billing_concepts = $specialtyProcedureData["billing_concepts"];
                $specialtyProcedure->preparation_comments = $specialtyProcedureData["preparation_comments"];
                $specialtyProcedure->observation = $specialtyProcedureData["observation"];
                $specialtyProcedure->save();
            });
            return response()->json([
                "message" => "Datos guardados correctamente.",
                "status_code" => Response::HTTP_CREATED
            ], Response::HTTP_CREATED);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "message" => "Ocurrió un error al insertar los datos.",
                "error" => $e->getMessage(),
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showSpecialtyProcedures($id)
    {
        try {
            $specialtyProcedures = Procedure::join(
                "procedure_speciality_services",
                "procedure_speciality_services.procedure_id",
                "procedures.id"
            )->join(
                "speciality_services",
                "speciality_services.id",
                "procedure_speciality_services.speciality_service_id"
            )->where("procedures.id", $id)
            ->get([
                "procedure_speciality_services.id",
                "speciality_services.name",
                "procedure_speciality_services.billing_concepts",
                "procedure_speciality_services.preparation_comments",
                "procedure_speciality_services.observation"
            ]);

            return response()->json([
                "data" => $specialtyProcedures,
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "message" => "Ocurrió un error al mostrar los datos.",
                "error" => $e->getMessage(),
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     *
     * Fecha actualización:  2025/01/09
     * Descripción: Este método ha sido actualizado por @author: Neyder Martinez para manejar la relación de muchos a muchos entre
     * Procedimiento y Especialidades. Al actualizar un procedimiento, se pueden asociar o eliminar una o más
     * especialidades a través de la tabla pivote `procedure_speciality_service`,.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $specialities = trim($request['specialities'], '"');
        $specialitiesArray = json_decode($specialities);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->errorResponse('El formato de especialidades no es válido.', 400);
        }

        $request->merge(['specialities' => $specialitiesArray]);

        $rules = [
            'id' => 'required|exists:procedures,id',
            'specialities' => 'required|array',
            'specialities.*' => 'exists:speciality_services,id',
            'name' => 'required',
            'code' => 'required|unique:procedures,code,' . $request->id,
            'cups' => 'required',
            'concepto_facturacion' => 'nullable',
            'observation' => 'nullable',
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            $confirm_procedure = Procedure::whereId($request->id)->first();
            if ($confirm_procedure) {
                $name = $confirm_procedure->name  ;

                // Guardando archivo si se adjunta
                $files = $_FILES;
                if (count($files)>0) {

                    $fileResult = $this->controller->saveFileInStorageNative(
                        "procedures/preparations/procedure_$confirm_procedure->id/",
                        $files['file']
                    );
                    $confirm_procedure->path_preparation = $fileResult->fullPath ?  str_replace("//","/",$fileResult->fullPath) : $confirm_procedure->path_preparation ;
                    $confirm_procedure->path_file_name =$files['file']['name'] ? $files['file']['name'] : $confirm_procedure->path_file_name ;

                }

                // Actualizar los datos del procedimiento
                $confirm_procedure->observation = $request->observation ?? $confirm_procedure->observation;
                $confirm_procedure->name = $request->name ?? $confirm_procedure->name;
                $confirm_procedure->code = $request->code ?? $confirm_procedure->code;
                $confirm_procedure->cups = $request->cups ?? $confirm_procedure->cups;
                $confirm_procedure->concepto_facturacion = $request->concepto_facturacion ?? $confirm_procedure->concepto_facturacion;

                // Sincronizar las especialidades con el procedimiento
                if ($request->has('specialities')) {
                    $confirm_procedure->procedure_speciality_services()->sync(
                        collect($request->specialities)->mapWithKeys(function ($speciality) {
                            return [$speciality => [
                                'updated_at' => now(),
                            ]];
                        })->toArray()
                    );
                }


                $confirm_procedure->save();

                return $this->successResponse("Examen:  {$name}, se ha actualizado correctamente");

            }else {
                return $this->errorResponse('No se encuentra el examen, por favor verifica', 403);
            }

        } catch (\Throwable $th) {
            Log::error('FALLA EN LA FUNCIÓN update  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            Log::error($th);

            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_PC0003',$th->getMessage(),400);

        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     *
     * Fecha actualización:  2025/01/09
     * Descripción: Este método ha sido actualizado por @author: Neyder Martinez para manejar la relación de muchos a muchos entre
     * Procedimiento y Especialidades. Ahora, Elimina de manera lógica el recurso especificado (Procedure) y sus relaciones asociadas.
     * Primero se elimina el procedimiento de manera lógica y, si la eliminación es exitosa,
     * se eliminan las relaciones asociadas en la tabla pivot 'procedure_speciality_services'.
     *
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
    */
    public function destroy($id)
    {
        try {
            $procedure = Procedure::find($id);
            if ($procedure) {
                $procedureDeleted = $procedure->delete();

                if ($procedureDeleted) {
                    $procedure->procedure_speciality_services()->update(['procedure_speciality_services.deleted_at' => now()]);
                    return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
                } else {
                    return $this->errorResponse('No se pudo eliminar el procedimiento, intente nuevamente.', 500);
                }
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
     *
     * Fecha actualización:  2025/01/10
     * Descripción: Este método ha sido actualizado por @author: Neyder Martinez para listar los examenes asociados a una especialidad específica.
     * La lógica fue actualizada para manejar relaciones de muchos a muchos entre Procedure y Speciality a través de la tabla pivote procedure_speciality_services.
     * Ahora, el método utiliza una consulta relacional para buscar examenes relacionados con una especialidad específica
     *
     * @return \Illuminate\Http\Response
     */
    public function procedureBySpeciality($speciality)
    {
        try {
            $procedures = ProcedureSpecialityService::join("procedures", "procedure_id", "procedures.id")
            ->leftJoin("resources", "resources.id", "procedures.procedure_type")
            ->leftJoin("resources as BC", "BC.id", "procedure_speciality_services.billing_concepts")
            ->where("speciality_service_id", $speciality)
            ->orderBy('name', 'asc')
            ->get([
                "procedure_speciality_services.id as procedure_specialty_service_id",
                "procedures.id",
                "procedures.name",
                "procedures.code",
                "resources.code AS procedure_type_code",
                "resources.id AS procedure_type_id",
                "procedure_speciality_services.billing_concepts",
                "BC.code AS billing_concepts_code",
                "procedure_speciality_services.preparation_comments",
                "procedure_speciality_services.observation"
            ]);
            return $this->successResponse($procedures);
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
            Log::error('FALLA EN LA FUNCIÓN listAdminProcedure  DEL CONTROLADOR  ProcedureController:' . $th->getMessage());
            Log::error($th);
            return $this->errorResponseInfo('Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_PC0001',$th->getMessage(),400);

        }

    }
}
