<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\TabHomologationResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomologationResourceController extends Controller
{
    /**
     * Actualiza las relaciones de homologación entre recursos padres e hijos. 
     * Primero elimina todas las relaciones existentes para el padre especificado y 
     * luego crea las nuevas relaciones
     * @author: Yulisa Jiménez
     * Fecha creación: 2025/06/20
     * @param request  
     */
    public function updateHomologationResources(Request $request)
    {
        $validated = $request->validate([
            'id_padre' => 'required|integer',
            'id_hijo' => 'required|array',
            'id_hijo.*' => 'integer'
        ]);

        DB::beginTransaction();
        try {
            TabHomologationResource::where('id_padre', $validated['id_padre'])->delete();

            foreach ($validated['id_hijo'] as $hijoId) {
                TabHomologationResource::create([
                    'id_padre' => $validated['id_padre'],
                    'id_hijo' => $hijoId
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Relaciones actualizadas correctamente']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Consulta todos los recursos hijos asociados a un recurso padre a través de la tabla de homologación.
     * @author: Yulisa Jiménez
     * Fecha creación: 2025/06/20
     * @param $id_padre  
     */
    public function consultHomologationResources($id_padre)
    {
        try {
            $hijos = Resource::join('tab_homologation_resources', 'resources.id', '=', 'tab_homologation_resources.id_hijo')
                ->where('tab_homologation_resources.id_padre', $id_padre)
                ->select('resources.id', 'resources.resource_category_id', 'resources.code', 'resources.name')
                ->get();

            if ($hijos->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron hijos para el recurso padre indicado.'
                ], 404);
            }

            return response()->json($hijos, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}