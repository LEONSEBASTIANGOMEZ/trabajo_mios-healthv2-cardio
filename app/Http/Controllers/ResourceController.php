<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\ResourceCategory;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class ResourceController extends Controller
{
    public function categoryIndex()
    {
        try {
            $resourcesCategory = ResourceCategory::all()->toArray();
            return response()->json([
                "data" => $resourcesCategory,
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "message" => "A ocurrido un error al consultar las categorías de los recursos.",
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $resource = Resource::categoryFilter($request->category);
            if ($request->category == 26) {
                $resources = $resource->get(["name", "code", "id", "duration"])->toArray();
            } else {
                $resources = $resource->get(["name", "code", "id"])->toArray();
            }
            return response()->json([
                "data" => $resources,
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "message" => "A ocurrido un error al consultar el recurso solicitado",
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $data=$request->validate([
                "name" => "required|string",
                "code" => "required|string",
                "resource_category_id" => "required|numeric|exists:resource_categories,id",
                'duration' => 'nullable|date_format:H:i',
            ]);
            // Convertir hh:mm:ss a hh:mm
            // $time = \Carbon\Carbon::createFromFormat('H:i:s', $data['duration']);
            // $data['duration'] = $time->format('H:i');
            if (!empty($data['duration'])) {
                $time = \Carbon\Carbon::createFromFormat('H:i', $data['duration']);
                $data['duration'] = $time->format('H:i');
            }

            Resource::create($data);
            return response()->json([
                "message" => "Recurso creado exitosamente!!",
                "status_code" => Response::HTTP_CREATED
            ], Response::HTTP_CREATED);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return $this->errorResponseInfo('Presentamos un problema, por favor inténtalo más tarde. [LACARDIO01]',$e->getMessage(),400
            );
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Resource  $resource
     * @return \Illuminate\Http\Response
     */
    public function show(Resource $resource)
    {
        try {
            return response()->json([
                "data" => $resource,
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "error" => "Ocurrió un error al consultar el recurso.",
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Resource  $resource
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Resource $resource)
    {
        try {
            $data=$request->validate([
                "name" => "string",
                "code" => "string",
                "resource_category_id" => "numeric|exists:resource_categories,id",
                'duration' => 'nullable|date_format:H:i',
            ]);
            // Convertir hh:mm:ss a hh:mm
            // $time = \Carbon\Carbon::createFromFormat('H:i:s', $data['duration']);
            // $data['duration'] = $time->format('H:i');
            if (!empty($data['duration'])) {
                $time = \Carbon\Carbon::createFromFormat('H:i', $data['duration']);
                $data['duration'] = $time->format('H:i');
            }

            foreach ($data as $key => $value) {
                $resource->$key = $value;
            }
            $resource->update($data);
            return response()->json([
                "message" => "Recurso actualizado exitosamente!!",
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return $this->errorResponseInfo('Presentamos un problema, por favor inténtalo más tarde. [LACARDIO02]',$e->getMessage(),400
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Resource  $resource
     * @return \Illuminate\Http\Response
     */
    public function destroy(Resource $resource)
    {
        try {
            $resource->delete();
            return response()->json([
                "message" => "Recurso eliminado exitosamente!!",
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "error" => "Ocurrió un error al eliminar el recurso.",
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ]);
        }
    }

    public function restore($id)
    {
        try {
            $resource = Resource::find($id);
            if ($resource) {
                $resource->restore();
            }
            return response()->json([
                "message" => "Recurso restaurado exitosamente!!",
                "status_code" => Response::HTTP_OK
            ], Response::HTTP_OK);
        } catch (Exception $e) {
            Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
            return response()->json([
                "error" => "Ocurrió un error al restaurar el recurso.",
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR
            ]);
        }
    }
}
