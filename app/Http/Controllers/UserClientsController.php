<?php

namespace App\Http\Controllers;

use App\Models\UserClients;
use App\Models\Client;
use App\Models\Adress;
use App\Models\Email;
use App\Models\Phone;


use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserClientsController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->only('username', 'password');
        $validator = Validator::make($data, ['username' => 'required', 'password' => 'required']);
        if (!$validator->fails()) {
            try {
                if (!$token = JWTAuth::attempt($data)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Invalid credentials',
                    ]);
                }

            } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
                return response()->json([
                    'status' => false,
                    'error' => $e->getMessage(),
                    'message' => 'Valid credentials',
                ]);
            }
            $user = UserClients::where('username', $request->username)->get();
            return response()->json([
                'status' => true,
                'token' => compact('token'),
                'message' => 'Valid credentials',
                'user' => $user,
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
    }
    public function statusToken()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenInvalidException) {
                return response()->json(['message' => 'Token is Invalid', 'status' => false], 400);
            } else if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException) {
                return response()->json(['message' => 'Token is Expired', 'status' => false], 400);
            } else {
                return response()->json(['status' => 'Usuario no autorizado'], 401);
            }
        }
        return response()->json(['message' => 'Valid Token', 'status' => true], 200);
    }

    public function logout(Request $request)
    {
        $this->validate($request, [
            'token' => 'required',
        ]);
        try {
            JWTAuth::invalidate($request->token);
            return response()->json([
                'success' => true,
                'message' => 'Se cerro sesion correctamente.',
            ]);
        } catch (JWTException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrio un error, vuelve a intentarlo',
            ], 500);
        }
    }
    public function getClient(Request $request)
    {
        try {
            $client_id = session('id_client');
            $response = Client::where('id', $client_id)
            ->with(['phones' => function($query){
                return $query->orderBy('created_at','DESC')->take(1);
                }])
            ->with(['adresses' => function($query){
                return $query->orderBy('created_at','DESC')->take(1);
                }])
            ->with(['emails' => function($query){
                return $query->orderBy('created_at','DESC')->take(1);
                }])->get();

            return $this->successResponse($response);
        } catch (\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al mostrar el recurso solicitado. Detalle: ' . $th, 500);
        }
    }
    
    public function updateClient(Request $request)
        {
            try{
            $validator = validator::make($request->all(),[
                'direccion'    => 'required',
                'celular' => 'required',
                'correo'      => 'required',
            ]);
    
            if($validator->fails()){
                return response()->json($validator->errors(), 400);
            }
            $client_id=session('id_client');
            
            $adres = Adress::create([
                'client_id' => $client_id,
                'user_id'=>1,
                'place_id'=>1,
                'adress'=>$request->direccion,
            ]);
            $phone = Phone::create([
                'client_id' => $client_id,
                'user_id'=>1,
                'place_id'=>1,
                'telephone_type_id'=>58,
                'telephone'=>$request->celular,
            ]);
            $emails = Email::create([
                'client_id' => $client_id,
                'user_id'=>1,
                'email'=>$request->correo,
            ]);
            if(!empty($request->password)){
            $user = UserClients::where('id_client', $client_id)->first();
            $user->password = bcrypt($request->password);
            $user->save();
            }
            return response()->json(['Actualizacion exitosa'],200);
        }catch(\Throwable $th) {
            return $this->errorResponse('Ocurrio un error al intentar actualizar los datos. Detalle: ' . $th, 500);
        }
    }
}
