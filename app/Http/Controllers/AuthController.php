<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['login']]);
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
        if (!$token = JWTAuth::attempt([
            'identification' => $credentials['identification'],
            'password' => $credentials['password']
        ])
        ) {
            return $this->errorResponse('Unauthorized',401);
        }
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

}
