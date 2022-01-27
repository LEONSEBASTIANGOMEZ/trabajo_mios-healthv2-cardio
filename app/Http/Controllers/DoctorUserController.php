<?php

namespace App\Http\Controllers;

use App\Models\DoctorUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DoctorUserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        try{
            // return $this->successResponse(Campaign::orderBy('created_at', 'DESC')->paginate(10));
            return $this->successResponse(DoctorUser::orderBy('first_name', 'asc')->get());
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }

    }

    /**
     * Show the form for creating a new resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules= [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'identification' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                $request->password=bcrypt($request->identification);
                $data = DoctorUser::create($request->all());
                $response= $data;
                return $this->successResponse($response, $request->all());
            }

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: '.$th, 500);
        }
    }

    /**
     * Display the specified resource.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function show(DoctorUser $id)
    {
        try{
            if (DoctorUser::find($id)){
                $response= DoctorUser::find($id);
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
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function edit(DoctorUser $doctorUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, DoctorUser $doctorUser)
    {
        $rules= [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'identification' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        try{
            if ($validator->fails()){
                return $this->errorResponse($validator->errors()->first(), 400);
            }
            else{
                DoctorUser::where('id', $request->id)->update($request->all());
                $response= DoctorUser::where('id', $request->id);
                return $this->successResponse("Recurso editado satisfactoriamente", $request->all());
            }

        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar crear el recurso. Detalle: '.$th, 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\DoctorUser  $doctorUser
     * @return \Illuminate\Http\Response
     */
    public function destroy(DoctorUser $id)
    {
        try{
            if(DoctorUser::find($id)){
                DoctorUser::where('id', $id)->delete();
                return $this->successResponse("Recurso eliminado de manera satisfactoria", $id);
            }
            else{
                if(DoctorUser::onlyTrashed()->find($id)){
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
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @param  \App\Models\Campaign  $Campaign
     * @return \Illuminate\Http\Response
     */
    public function restore($id)
    {
        try{
            if(DoctorUser::onlyTrashed()->find($id)){
                DoctorUser::onlyTrashed()->find($id)->restore();
                return $this->successResponse("Recurso recuperado de manera satisfactoria", $id);
            }
            else{
                if(DoctorUser::find($id)){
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

    /**
     * Display a listing of the resource paginate.
     * @author:  Yanelis Sardoth
     * Fecha creación:  2022/01/26
     * @return \Illuminate\Http\Response
     */
    public function paginate($per_page)
    {

/*error: "Ocurrio un error al intentar listar los recursos. Detalle: Error: Class 'App\\DoctorUser' not found in C:\\xampp\\htdocs\\mios-healthv2\\app\\Http\\Controllers\\DoctorUserController.php:206\nStack trace:\n#0 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Controller.php(54): 
App\\Http\\Controllers\\DoctorUserController->paginate('5')\n#1 
C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\
ControllerDispatcher.php(45): Illuminate\\Routing\\Controller->callAction('paginate', 
Array)\n#2 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\
Routing\\Route.php(239): Illuminate\\Routing\\ControllerDispatcher->dispatch(Object(Illuminate\\
Routing\\Route), Object(App\\Http\\Controllers\\DoctorUserController), 'paginate')\n#3
 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\
 Route.php(196): Illuminate\\Routing\\Route->runController()\n#4 C:\\xampp\\htdocs\\mios-healthv2
 \\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php(685): 
 Illuminate\\Routing\\Route->run()\n#5 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\
 framework\\src\\Illuminate\\Pipeline\\Pipeline.php(128): Illuminate\\Routing\\Router->
 Illuminate\\Routing\\{closure}(Object(Illuminate\\Http\\Request))\n#6 C:\\xampp\\htdocs\\
 mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Middleware\\
 SubstituteBindings.php(41): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\
 {closure}(Object(Illuminate\\Http\\Request))\n#7 C:\\xampp\\htdocs\\mios-healthv2\\
 vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): 
 Illuminate\\Routing\\Middleware\\SubstituteBindings->handle(Object(Illuminate\\Http\\Request), 
 Object(Closure))\n#8 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate
 \\Routing\\Middleware\\ThrottleRequests.php(59): Illuminate\\Pipeline\\Pipeline->Illuminate\\
 Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#9 C:\\xampp\\htdocs\\mios-healthv2\\
 vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Illuminate\\Routing\\
 Middleware\\ThrottleRequests->handle(Object(Illuminate\\Http\\Request), Object(Closure), 60, '1')
 \n#10 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(103): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#11 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php(687): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#12 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php(662): Illuminate\\Routing\\Router->runRouteWithinStack(Object(Illuminate\\Routing\\Route), Object(Illuminate\\Http\\Request))\n#13 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php(628): Illuminate\\Routing\\Router->runRoute(Object(Illuminate\\Http\\Request), Object(Illuminate\\Routing\\Route))\n#14 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Routing\\Router.php(617): Illuminate\\Routing\\Router->dispatchToRoute(Object(Illuminate\\Http\\Request))\n#15 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php(165): Illuminate\\Routing\\Router->dispatch(Object(Illuminate\\Http\\Request))\n#16 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(128): Illuminate\\Foundation\\Http\\Kernel->Illuminate\\Foundation\\Http\\{closure}(Object(Illuminate\\Http\\Request))\n#17 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest.php(21): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#18 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#19 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest.php(21): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#20 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Illuminate\\Foundation\\Http\\Middleware\\TransformsRequest->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#21 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\ValidatePostSize.php(27): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#22 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Illuminate\\Foundation\\Http\\Middleware\\ValidatePostSize->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#23 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Middleware\\CheckForMaintenanceMode.php(63): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#24 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Illuminate\\Foundation\\Http\\Middleware\\CheckForMaintenanceMode->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#25 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\fruitcake\\laravel-cors\\src\\HandleCors.php(58): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#26 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Fruitcake\\Cors\\HandleCors->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#27 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\fideloper\\proxy\\src\\TrustProxies.php(57): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#28 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(167): Fideloper\\Proxy\\TrustProxies->handle(Object(Illuminate\\Http\\Request), Object(Closure))\n#29 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Pipeline\\Pipeline.php(103): Illuminate\\Pipeline\\Pipeline->Illuminate\\Pipeline\\{closure}(Object(Illuminate\\Http\\Request))\n#30 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php(140): Illuminate\\Pipeline\\Pipeline->then(Object(Closure))\n#31 C:\\xampp\\htdocs\\mios-healthv2\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Http\\Kernel.php(109): Illuminate\\Foundation\\Http\\Kernel->sendRequestThroughRouter(Object(Illuminate\\Http\\Request))\n#32 C:\\xampp\\htdocs\\mios-healthv2\\public\\index.php(55): Illuminate\\Foundation\\Http\\Kernel->handle(Object(Illuminate\\Http\\Request))\n#33 {main}"
error_code: 500*/

        try{
            return $this->successResponse(DoctorUser::paginate($per_page), $per_page);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }

    /**
     * Display a listing of the resource paginate filter.
     * @author:  Cesar Cuellar
     * Fecha creación:  2021/12/23
     * @return \Illuminate\Http\Response
     */
    public function paginateFilter($per_page, $filter = '')
    {
        try{
            if ($filter == '') {
                return $this->successResponse(DoctorUser::orderBy('name', 'asc')->paginate($per_page), $per_page);
            }else{
                return $this->successResponse(DoctorUser::where('first_name','like','%'.$filter.'%')->orWhere('last_name','like','%'.$filter.'%')->orderBy('name', 'asc')->paginate($per_page), $per_page);
            }
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos. Detalle: '.$th, 500);
        }
    }


}
