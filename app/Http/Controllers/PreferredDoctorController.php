<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreferredDoctor;
use Illuminate\Support\Facades\Log;

class PreferredDoctorController extends Controller
{
    public function index($specialityId){
        // try {
            return $this->successResponse(PreferredDoctor::where('state',1)
                                                        ->where('specialityService_id', $specialityId)
                                                        ->orderBy('name')
                                                        ->get());
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        // }
    }
}
