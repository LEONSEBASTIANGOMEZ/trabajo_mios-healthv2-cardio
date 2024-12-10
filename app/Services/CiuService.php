<?php

namespace App\Services;

use App\Traits\RequestService;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;


class CiuService
{
    use RequestService;
    public $baseUri;
    public $secret;

    public function __construct()
    {
        $this->baseUri = config('services.ciu.base_uri');
        if(empty($this->baseUri)) throw new Exception('Configuracion incompleta, pendiente variable "CIU_SERVICES_BASE_URI" en Env', 1);
        $this->secret = JWTAuth::getToken();
    }

    /**
     * Metodo para consultar la informacion de varios empleados por rrhh_id
     * @param Array $rrhh_id[]
     */
    public function getMergeRrhhData($rrhh_id){
        return $this->jsonRequest('POST', '/api/users/merge/rrhh', ['rrhh_ids' => $rrhh_id])->data ?? [];
    }
}
