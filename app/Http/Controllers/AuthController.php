<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Hash;
use App\Models\passwordReset;
use Carbon\Carbon;
use App\Models\Roles;
use App\Services\ServinteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->middleware('auth', ['except' => ['login','reset_password','update_password','testConnection']]);
        $this->notificationService = $notificationService;
    }

    /** login
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @link http://127.0.0.1:8007/api/auth/login
     * @return \Illuminate\Http\Response
     */
    public function login()
    {
        $credentials = request(['identification', 'password']);
        $validator = Validator::make($credentials, [
            'identification' => 'required',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse($validator->errors(),422);
        }
        $token = JWTAuth::attempt([
            'identification' => $credentials['identification'],
            'password' => $credentials['password']
        ]);
        if (!$token) {
            return $this->errorResponse('Contraseña o identificación errada',403);
        }
        //Confirm rol
        $info = array();
        $info["roles"] = Roles::get_role_use(auth()->user()->id);
        if(auth()->user()->doctor_id){
            $info["doctor_id"] = auth()->user()->doctor_id;
        }
        $jwt_extra = [
            'info'=>$info
        ];
        $token = auth()->claims($jwt_extra)->attempt($credentials);

        $user = auth()->user()->first_name.' '.auth()->user()->last_name;
        $response = [
            'user' => $user ?? '',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60
        ];
        return $this->successResponse($response);
    }
    /** logout
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @link http://127.0.0.1:8007/api/auth/logout
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        JWTAuth::invalidate();
        return $this->successResponse('logged out');
    }
    /** token refresh
     * date 21/12/2022
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @link http://127.0.0.1:8007/api/auth/refresh
     * @return \Illuminate\Http\Response
     */
    public function refresh()
    {
        $response = [
            'access_token' => JWTAuth::refresh(),
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60
        ];
        return $this->successResponse($response);

    }
     /** reset pass
     * date 10/01/2023
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @link http://127.0.0.1:8007/api/auth/resetPassword
     * @return \Illuminate\Http\Response
     */
    public function reset_password(Request $request)
    {
        try {
            //confirm user
            $user = User::where('identification',$request->identification)->first();
            if ($user) {
                $token = bin2hex(random_bytes((30 - (30 % 2)) / 2));
                $ar1 = file_get_contents(storage_path("app/public/message/remember_pass_1.txt"));
                $ar2 = file_get_contents(storage_path("app/public/message/remember_pass_2.txt"));


                $body = $ar1.env('FRONT_AUTH_BASE_URI').'/password/create/'.$token.$ar2;
                $to = [$user->email];
                $response  = $this->notificationService->sendEmail($body,'Solicitud de cambio de contraseña.',$to,null,null,null);

                if($response == '"error"'){
                    return $this->errorResponse('Ocurrio un error con el envío del correo.', 400);
                }else{
                    passwordReset::where('user_id',$user->id)->update(['active'=>0]);
                    passwordReset::create([
                        'user_id' => $user->id,
                        'token' => $token,
                        'expire' => Carbon::now()->addDay(1)->timezone('America/Bogota')->format('Y-m-d H:i:s'),
                        'active' => 1
                    ]);
                    $name_domain = explode('@',$user->email);
                    $mail = substr($name_domain[0], 0, min(3, strlen($name_domain[0])-1)) .'*********'.'@' . $name_domain[1];
                    return $this->successResponse(['response'=> 'OK','mail' => $mail],200);
                }
            }else {
                return $this->errorResponse('No exite un usuario relacionado', 404);
            }
        } catch (\Throwable $th) {
            \Log::error('FALLA EN LA FUNCIÓN reset_password  DEL CONTROLADOR  AuthController:' . $th->getMessage());
            \Log::error($th);
            return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_AUTHC0004',$th->getMessage(),400);

        }

    }

     /** update pass
     * date 10/01/2023
     * @author Lina Hueso
     * @version 1
     * @param  \Illuminate\Http\Request |post
     * @link http://127.0.0.1:8007/api/auth/updatePassword/token
     * @return \Illuminate\Http\Response
     */
    public function update_password(Request $request,$token){

        try {
            $validator = \Validator::make(
                $request->all(),
                ['password' => 'required']
            );

            if ($validator->fails()) {
                return $this->errorResponse($validator->errors(), 400);
            }
            $now = Carbon::now();
            $now->timezone('America/Bogota');
            $expired = passwordReset::where([['token',$token],['active',1]])->orderBy('id','desc')->first();

            if($expired->expire < $now){
                return $this->errorResponse('Token vencido', 400);
            }
            $user = User::whereId($expired->user_id)->first();
            $user->password = Hash::make($request->password);
            $user->update();

            $expired->active = 0;
            $expired->update();

            $ar1 = file_get_contents(storage_path("app/public/message/answer.txt"));

            $body = $ar1;
            $to = [$user->email];
            $this->notificationService->sendEmail($body,'Cambio de contraseña exitoso.',$to,null,null,null);

            return $this->successResponse('Cambio de contrasena exitoso');


            } catch (\Throwable $th) {
                \Log::error('FALLA EN LA FUNCIÓN update_password  DEL CONTROLADOR  AuthController:' . $th->getMessage());
                \Log::error($th);
                return $this->errorResponseInfo( 'Presentamos un problema por favor intentado más tarde, si el error continua reportalo con soporte con el código CYM_AUTHC0005',$th->getMessage(),400);

            }

    }
    /**
     * Endpoint público que intenta login con el API de Servinte para que no se visualice las credenciales.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/10/28
    */
    public function testConnection(): JsonResponse
    {
        try {
            $servinteService = new ServinteService();
            return response()->json([
                'success' => true,
                'message' => 'Conexión exitosa con el API Servinte.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            Log::error('Error al autenticar con Servinte: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Fallo al conectarse con el API Servinte.',
                'error' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
