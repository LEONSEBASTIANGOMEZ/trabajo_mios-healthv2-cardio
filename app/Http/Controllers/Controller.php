<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Traits\ApiResponse;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests, ApiResponse;


    public function login(){
        $credentials = request(['username', 'password']);
        $fingerprint = request(["fingerprint"]);

        $token = auth()->attempt($credentials);
        if (!$token) {
            return $this->errorResponse('¡Oops! Tu usuario o contraseña son incorrectos, verifica la información.', 401, 'password');
        }
        return $this->respondWithToken($token);
    }

}
