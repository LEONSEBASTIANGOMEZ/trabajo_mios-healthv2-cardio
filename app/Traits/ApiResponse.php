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

    public function errorResponseInfo($errorMessage, $infoErrorMessage,$statusCode)
    {
        return response()->json(['error' => $errorMessage, 'error_info'=>$infoErrorMessage,'error_code' => $statusCode], $statusCode);
    }

}
