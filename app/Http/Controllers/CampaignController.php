<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\CampaignUser;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/23
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            return $this->successResponse(Campaign::orderBy('name', 'asc')->get());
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
     * Fecha creación:  2021/11/23
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'code' => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                if (Campaign::where("name",$request->name)->count() == 0){
                    $data = Campaign::create($request->all());
                    $response = $data;
                    return $this->successResponse($response, $request->all());
                }
                else{
                    return $this->errorResponse('Existe una campaña con el mismo nombre.', 500);
                }
            }
        } catch (\Throwable $th) {
            Log::error("Ocurrio un error al intentar crear el recurso. Detalle: " . $th);
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso.', 500);

        }
    }

    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/23
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
        try {
            if (Campaign::find($id)) {
                $response = Campaign::find($id);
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
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\Response
     */
    public function edit(Campaign $campaign)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/23
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'   => 'required',
            'name' => 'required',
            'code' => 'required'
            
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                Campaign::where('id', $request->id)->update($request->all());
                $response = Campaign::where('id', $request->id);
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
     * Fecha creación:  2021/11/23
     * @param  \App\Models\Campaign  $campaign
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (Campaign::find($id)) {
                Campaign::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (Campaign::onlyTrashed()->find($id)) {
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
     * Fecha creación:  2021/11/23
     * @param  \App\Models\Campaign  $Campaign
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (Campaign::onlyTrashed()->find($id)) {
                Campaign::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (Campaign::find($id)) {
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
            return $this->successResponse(Campaign::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }


    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/13
     * @return \Illuminate\Http\Response
     */
    public function campaignByUser($user)
    {
        // try {
            return $this->successResponse(CampaignUser::select('campaign_id')->where('user_id', $user)->get());
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ', 500);
        // }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/23
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try {
            if ($filter == '') {
                return $this->successResponse(Campaign::orderBy('name', 'asc')->paginate($per_page), $per_page);
            } else {
                return $this->successResponse(Campaign::where('name', 'like', '%' . $filter . '%')->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ', 500);
        }
    }

    /**
     * Get campaigns by doctor id
     */
    public function campaignByDoctor($doctorId){
        try {
            return Campaign::select("campaigns.*")
                        ->join("speciality_services","speciality_services.campaign_id","campaigns.id")
                        ->join("doctor_procedures","doctor_procedures.speciality_id","speciality_services.id")
                        ->where("doctor_procedures.doctor_id",$doctorId)
                        ->orderBy("campaigns.name")
                        ->groupBy("campaigns.id")
                        ->get();
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: ', 500);
        }
        
    }
}
