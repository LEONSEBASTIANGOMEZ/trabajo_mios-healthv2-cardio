<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class ProcedureController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try{
            // return $this->successResponse(Procedure::orderBy('created_at', 'DESC')->paginate(10));
            return $this->successResponse(Procedure::orderBy('name', 'asc')->get());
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
        $rules= [
            'name'          => 'required',
            'speciality_id' => 'required',
            'duration'      => 'required',
            'data'          => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                $data = Procedure::create($request->all());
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Procedure  $procedure
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            if (Procedure::find($id)){
                $response= Procedure::find($id);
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
        //
        $rules= [
            'id'            => 'required',
            'name'          => 'required',
            'speciality_id' => 'required',
            'duration'      => 'required',
            'data'          => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                Procedure::where('id', $request->id)->update($request->all());
                $response= Procedure::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: '.$th, 500);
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
        try{
            if(Procedure::find($id)){
                Procedure::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            }
            else{
                if(Procedure::onlyTrashed()->find($id)){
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
     * Fecha creación:  2021/11/24
     * @param  \App\Models\Procedure  $Procedure
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try{
            if(Procedure::onlyTrashed()->find($id)){
                Procedure::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            }
            else{
                if(Procedure::find($id)){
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
            return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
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
        try{
            return $this->successResponse(Procedure::where('speciality_id',$speciality)->orderBy('name', 'asc')->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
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
        try{
            if ($filter == '') {
                return $this->successResponse(Procedure::orderBy('name', 'asc')->paginate($per_page), $per_page);
            }else{
                return $this->successResponse(Procedure::where('name','like','%'.$filter.'%')
                ->orWhereHas('speciality_service', function ($query) use ($filter) {
                    return $query->where('name','like','%'.$filter.'%');
                })
                ->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }
}
