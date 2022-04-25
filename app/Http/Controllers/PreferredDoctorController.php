<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreferredDoctor;
use Illuminate\Support\Facades\Log;

class PreferredDoctorController extends Controller
{
    public function index(){
        try {
            return $this->successResponse(PreferredDoctor::where('state',1)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }
}
