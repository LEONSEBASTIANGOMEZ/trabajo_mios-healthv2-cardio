<?php

namespace App\Services;

use App\Traits\RequestService;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class EtlService
{
    use RequestService;
    public $baseUri;
    public $secret;
    public $client;

    public function __construct()
    {

       
        $this->baseUri = config('services.ETL.base_uri');
        if(empty($this->baseUri)) throw new Exception('Configuracion incompleta, pendiente variable "ETL_BASE_URI" en Env', 1);
        //$this->secret = JWTAuth::getToken();
        $this->client = new Client([
            'base_uri' => config('services.ETL.base_uri'),
        ]);
    }

    /** Metodo para sincronizar agenda por fecha especifica, doctor y especialidad
     * antes que se le liste las horas disponibles al asesor y no se cruce el horario
     */
    public function sycronice_schedule($params){ 
        $response = $this->client->post('/schedules', [
            'json' => $params
        ]);
        
        return $body = $response->getBody()->getContents();
    }


}

