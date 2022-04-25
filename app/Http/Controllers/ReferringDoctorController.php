<?php

namespace App\Http\Controllers;

use App\Models\ReferringDoctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReferringDoctorController extends Controller
{
    public function index(){
        try {
            return $this->successResponse(ReferringDoctor::where('state',1)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }
}
