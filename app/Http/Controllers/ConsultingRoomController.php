<?php

namespace App\Http\Controllers;

use App\Models\ConsultingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class ConsultingRoomController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            return $this->successResponse(ConsultingRoom::orderBy('name', 'asc')->get());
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
     * Fecha creación:  2021/11/26
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name'        => 'required',
            'code'        => 'required',
            'campaign_id' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } 
            // Validar que el código no exista
            $existingCode = ConsultingRoom::where('code', $request->input('code'))->first();
            if ($existingCode) {
                return $this->errorResponse('El código ya está en uso.', 409); 
            } else {
                $data = ConsultingRoom::create($request->all());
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\ConsultingRoom  $ConsultingRoom
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (ConsultingRoom::find($id)) {
                $response = ConsultingRoom::find($id);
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\ConsultingRoom  $ConsultingRoom
     * @return \Illuminate\Http\Response
     */
    public function edit(ConsultingRoom $ConsultingRoom)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ConsultingRoom  $ConsultingRoom
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'          => 'required',
            'name'        => 'required',
            'code'        => 'required',
            'campaign_id' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                ConsultingRoom::where('id', $request->id)->update($request->all());
                $response = ConsultingRoom::where('id', $request->id);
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\ConsultingRoom  $ConsultingRoom
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (ConsultingRoom::find($id)) {
                ConsultingRoom::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (ConsultingRoom::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/26
     * @param  \App\Models\ConsultingRoom $ConsultingRoom
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (ConsultingRoom::onlyTrashed()->find($id)) {
                ConsultingRoom::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (ConsultingRoom::find($id)) {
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
            return $this->successResponse(ConsultingRoom::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }

    /**
     * Display a listing of the resource by campaign.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function consultingRoomByCampaign($campaign)
    {
        try {
            return $this->successResponse(ConsultingRoom::where('campaign_id', $campaign)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }

    /**
     * Display a list of consulting room by procedure id 
     * @return \Illuminate\Http\Response
     */
    public function consultingRoomByProcedure($procedureId)
    {
        try {
            
            $rooms = ConsultingRoom::whereHas("procedures" , function($q) use ($procedureId){
                $q->where("procedure_id",$procedureId);
            })
            ->orderBy('name', 'asc')
            ->get()
            ;
            return $this->successResponse($rooms);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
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
                return $this->successResponse(ConsultingRoom::orderBy('name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(ConsultingRoom::where('name', 'like', '%' . $filter . '%')
                    ->orWhereHas('campaign', function ($query) use ($filter) {
                        return $query->where('name', 'like', '%' . $filter . '%');
                    })
                    ->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }


        /**
     * Display a list of consulting room by procedure id 
     * @return \Illuminate\Http\Response
     */
    public function consultingRoomByProcedureMultiple(Request $procedures)
    {
        try {
            
            $rooms = ConsultingRoom::whereHas("procedures" , function($q) use ($procedures){
                $q->whereIn("procedure_id",$procedures);
            })
            ->orderBy('name', 'asc')
            ->get()
            ;
            return $this->successResponse($rooms);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th, 500);
        }
    }


}
