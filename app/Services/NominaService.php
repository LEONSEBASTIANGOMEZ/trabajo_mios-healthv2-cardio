<?php

namespace App\Services;

use App\Traits\RequestService;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;


class NominaService
{
    use RequestService;
    public $baseUri;
    public $secret;

    public function __construct()
    {
        $this->baseUri = config('app.nominaBack');
        if(empty($this->baseUri)) throw new Exception('Configuracion incompleta, pendiente variable "URL_BACKEND_NOMINA" en Env', 1);
        $this->secret = JWTAuth::getToken() ? JWTAuth::getToken()->get() : null;
    }

    public function getHabilityDays($start, $end)
    {
        $requestBody = ['startDate' => $start, 'endDate' => $end];
        return $this->request('GET', '/api/getHabilityDays?'.http_build_query($requestBody))->data;
    }
}
