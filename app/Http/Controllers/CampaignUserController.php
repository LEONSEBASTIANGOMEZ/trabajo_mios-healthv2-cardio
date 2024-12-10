<?php

namespace App\Http\Controllers;

use App\Models\CampaignUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class CampaignUserController extends Controller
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

            return $this->successResponse(CampaignUser::all());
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
            'campaign_id' => 'required',
            'user_id'     => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                if (CampaignUser::where("campaign_id",$request->campaign_id)->where("user_id", $request->user_id)->count() == 0) {
                    $data = CampaignUser::create($request->all());
                    $response = $data;
                    return $this->successResponse($response, $request->all());
                }
                else{
                    return $this->errorResponse('Ya el usuario está asignado a la clínica seleccionada', 500);                    
                }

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
     * @param  \App\Models\CampaignUser  $CampaignUser
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            if (CampaignUser::find($id)) {
                $response = CampaignUser::find($id);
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
     * @param  \App\Models\CampaignUser  $CampaignUser
     * @return \Illuminate\Http\Response
     */
    public function edit(CampaignUser $CampaignUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/26
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CampaignUser  $CampaignUser
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules = [
            'id'          => 'required',
            'campaign_id' => 'required',
            'user_id'     => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try {
            if ($validator->fails()) {
                return $this->errorResponse($validator->errors()->first(), 400);
            } else {
                CampaignUser::where('id', $request->id)->update($request->all());
                $response = CampaignUser::where('id', $request->id);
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
     * @param  \App\Models\CampaignUser  $CampaignUser
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            if (CampaignUser::find($id)) {
                CampaignUser::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            } else {
                if (CampaignUser::onlyTrashed()->find($id)) {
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
     * @param  \App\Models\CampaignUser $CampaignUser
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try {
            if (CampaignUser::onlyTrashed()->find($id)) {
                CampaignUser::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            } else {
                if (CampaignUser::find($id)) {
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
            return $this->successResponse(CampaignUser::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);            
        }
    }

    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/06
     * @return \Illuminate\Http\Response
     */
    public function campaignByUser($user)
    {
        try {
            //return $this->successResponse(CampaignUser::select('campaign_id')->where('user_id', $user)->groupBy('campaign_id')->get());
            return $this->successResponse(CampaignUser::where('user_id', $user)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);            
        }
    }
}
