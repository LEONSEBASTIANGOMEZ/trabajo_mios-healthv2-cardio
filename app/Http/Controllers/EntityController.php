<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\EntityService;
use App\Models\Procedure;
use App\Models\SpecialityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EntityController extends Controller
{
    public function index(){
        try {
            return $this->successResponse(Entity::where('state',1)->get());
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
            return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        }
    }

    public function entitiesByCampign($campaignId){
        // try {
            $specialities = SpecialityService::where('campaign_id', '=', $campaignId)->get()->pluck('id');
            $entitiesId = EntityService::whereIn('specialityService_id', $specialities)->orderBy('id')->get()->pluck('entity_id');
            return $this->successResponse(Entity::where('state',1)
                                                ->whereIn('id', $entitiesId)
                                                ->orderBy('name')
                                                ->get());
        // } catch (\Throwable $th) {
        //     Log::error('Ocurrio un error al intentar listar los recursos. Detalle: ' . $th);
        //     return $this->errorResponse('Ocurrio un error al intentar listar los recursos.', 500);
        // }
    }
}
