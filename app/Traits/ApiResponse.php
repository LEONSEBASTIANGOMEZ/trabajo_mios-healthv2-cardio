<?php

namespace App\Traits;

// use App\Models\LogResponse;
use Illuminate\Http\Response;

trait ApiResponse
{
    public function successResponse($data, $request = null, $statusCode = Response::HTTP_OK)
    {
        // $this->logResponse($request);
        return response()->json($data, $statusCode);
    }

    public function errorResponse($errorMessage, $statusCode)
    {
        return response()->json(['error' => $errorMessage, 'error_code' => $statusCode], $statusCode);
    }

    // public function logResponse($request = null){
    //     $request_method = $_SERVER['REQUEST_METHOD'];
    //     $token = str_replace("Bearer ","",getallheaders()["Authorization"]);
    //     $tokenParts = explode(".", $token);
    //     $tokenPayload = base64_decode($tokenParts[1]);
    //     $jwtPayload = json_decode($tokenPayload);
    //     LogResponse::create([
    //         'user_id' =>$jwtPayload->rrhh_id,
    //         'endpoint' => url()->current(),
    //         'method' => $request_method,
    //         'request_parameters' => is_array($request) ? json_encode($request) : $request
    //     ]);
    // }
}
