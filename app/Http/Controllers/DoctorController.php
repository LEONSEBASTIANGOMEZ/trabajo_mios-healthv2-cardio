<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// use Illuminate\Support\Collection;
// use Illuminate\Pagination\LengthAwarePaginator;

class DoctorController extends Controller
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
            // return $this->successResponse(Doctor::orderBy('created_at', 'DESC')->paginate(10));
            return $this->successResponse(Doctor::all());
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
            'user_id'            => 'required',
            'speciality_id'      => 'required',
            'consulting_room_id' => 'required',
            'data'               => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                $Doctor = Doctor::where([
                    ['data->day',$request->data['day']],
                    ['consulting_room_id',$request->consulting_room_id]
                ])->get();
                if (sizeof($Doctor)) {
                    $start  = strtotime($request->data['start']);
                    $end    = strtotime($request->data['end']);
                    foreach ($Doctor as $value) {
                        $register_start = strtotime($value->data['start']);
                        $register_end   = strtotime($value->data['end']);
                        if ( ($value->doctor_id != $request->user_id ) &&   ((($start >= $register_start) && ($start < $register_end )) || (($register_start >= $start) && ($register_start < $end)))) {
                            //return ["El horario ".$request->data['start']." - ".$request->data['end']. "en el consultorio #".$request->consulting_room_id." ya se encuentra ocupado" => $value];
                            return $this->errorResponse("El horario ".$request->data['start']." - ".$request->data['end']. "en el consultorio #".$request->consulting_room_id." ya se encuentra ocupado", 413);
                        }
                    }
                }
                $data = Doctor::create($request->all());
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
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try{
            if (Doctor::find($id)){
                $response= Doctor::find($id);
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
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function edit(Doctor $Doctor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/11/24
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        //
        $rules= [
            'id'                 => 'required',
            'user_id'            => 'required',
            'speciality_id'      => 'required',
            'consulting_room_id' => 'required',
            'preferent'          => 'required',
            'data'               => 'required'
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                Doctor::where('id', $request->id)->update($request->all());
                $response= Doctor::where('id', $request->id);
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
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try{
            if(Doctor::find($id)){
                Doctor::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            }
            else{
                if(Doctor::onlyTrashed()->find($id)){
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
     * @param  \App\Models\Doctor  $Doctor
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try{
            if(Doctor::onlyTrashed()->find($id)){
                Doctor::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            }
            else{
                if(Doctor::find($id)){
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
            return $this->successResponse(Doctor::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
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
        try{
            return $this->successResponse(Doctor::where('consulting_room_id',$consultingRoom)->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }

    /**
     * Display a listing of the resource by user.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/03
     * @return \Illuminate\Http\Response
     */
    public function doctorByUser($user)
    {
        try{
            return $this->successResponse(Doctor::where('user_id',$user)->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }

    /**
     * Display a listing of the resource by procedure.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/16
     * @return \Illuminate\Http\Response
     */
    public function doctorByProcedure($procedure)
    {
        try{
            $Procedure = Procedure::find($procedure);
            return $this->successResponse(Doctor::where('speciality_id',$Procedure->speciality_id)->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }


    /**
     * Display a listing of the resource by procedure.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2021/12/17
     * @return \Illuminate\Http\Response
     */
    public function doctorBySpeciality($speciality)
    {
        try{
            $Procedure = Procedure::find($speciality);
            return $this->successResponse(Doctor::select('user_id','speciality_id')->where('speciality_id',$speciality)->distinct()->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }



}