<?php

namespace App\Http\Controllers;

use App\Models\DoctorProcedureQuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class DoctorProcedureQuotaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            return $this->successResponse(DoctorProcedureQuota::all());

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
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
        $rules= [
            'doctor_id'    => 'required',
            'procedure_id' => 'required',
            'quotas'       => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                $data = DoctorProcedureQuota::create($request->all());
                $response= $data;
                return $this->successResponse($response, $request->all());
            }

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: '.$th, 500);
        }
    }

    /**
     * Display the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorProcedureQuota  $DoctorProcedureQuota
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            if (DoctorProcedureQuota::find($id)){
                $response= DoctorProcedureQuota::find($id);
                return $this->successResponse($response, $id);
            }
            else{
                return $this->errorResponse('El recurso solicitado no existe', 400);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado. Detalle: '.$th, 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorProcedureQuota  $DoctorProcedureQuota
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorProcedureQuota $DoctorProcedureQuota)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\DoctorProcedureQuota  $DoctorProcedureQuota
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $rules= [
            'id'           => 'required',
            'doctor_id'    => 'required',
            'procedure_id' => 'required',
            'quotas'       => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                DoctorProcedureQuota::where('id', $request->id)->update($request->all());
                $response= DoctorProcedureQuota::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: '.$th, 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorProcedureQuota  $DoctorProcedureQuota
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{
            if(DoctorProcedureQuota::find($id)){
                DoctorProcedureQuota::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            }
            else{
                if(DoctorProcedureQuota::onlyTrashed()->find($id)){
                    return $this->errorResponse('El recurso ya fue eliminado con anterioridad utilice el método restore si desea recuperarlo', 400);
                }
                else{
                    return $this->errorResponse('No existe el recurso requerido', 400);
                }
            }
        }
        catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso. Detalle: '.$th, 500);
        }
    }

    /**
     * Restore the specified resource from storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/29
     * @param  \App\Models\DoctorProcedureQuota $DoctorProcedureQuota
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try{
            if(DoctorProcedureQuota::onlyTrashed()->find($id)){
                DoctorProcedureQuota::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            }
            else{
                if(DoctorProcedureQuota::find($id)){
                    return $this->errorResponse('El recurso no ha sido eliminado con anterioridad', 400);
                }
                else{
                    return $this->errorResponse('El recurso no existe', 400);
                }
            }
        }
        catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar eliminar el recurso. Detalle: '.$th, 500);
        }
    }

    // /**
    //  * Display a listing of the resource paginate.
    //  * @author:  Cesar Cuellar
    //  * Fecha creación:  2021/11/30
    //  * @return \Illuminate\Http\Response
    //  */
    // public function paginate($items, $perPage,$setDefaultOption = true, $options = [])
    // {
    //     if($setDefaultOption){
    //         $options = ['path' => request()->url(), 'query' => request()->query()];
    //     }
    //     $page = request()->input('page', 1); // Get the current page or default to 1
    //     $items = $items instanceof Collection ? $items : Collection::make($items);
    //     return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    // }

    /**
     * Display a listing of the resource paginate.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/01
     * @return \Illuminate\Http\Response
     */
    public function paginate($per_page)
    {
        try{
            return $this->successResponse(DoctorProcedureQuota::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }

    /**
     * Display a listing of the resource by doctor.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/02
     * @return \Illuminate\Http\Response
     */
    public function doctorProcedureQuotaByDoctor($doctor)
    {
        try{
            return $this->successResponse(DoctorProcedureQuota::where('doctor_id',$doctor)->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }
}
