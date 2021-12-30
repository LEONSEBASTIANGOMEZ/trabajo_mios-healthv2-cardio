<?php

namespace App\Services;

use App\Traits\RequestService;
use Exception;
use JWTAuth;

class NotificationService
{
    use RequestService;
    public $baseUri;
    public $secret;

    public function __construct()
    {
        $this->baseUri = config('app.notificationBack');
        if(empty($this->baseUri)) throw new Exception('Configuracion incompleta, pendiente variable "URL_BACKEND_NOTIFICATION" en Env', 1);
        $this->secret = JWTAuth::getToken() ? JWTAuth::getToken()->get() : null;
    }


    /**
     * Servicio que permite el envio de correos utilizando el API de notifications
     * @param $template
     * @param $params
     * @param $subject
     * @param $to
     * @param array $cc
     * @param array $cco
     * @throws \Throwable
     */
    public function sendEmail($body, $subject, $to, $cc, $cco, $document)
    {
        $request = new \stdClass();
        $request->to = $to; //para quien "son arreglos"
        $request->subject = $subject; //asunto
        $request->body = $body;
        $request->cc = $cc; // con copia
        $request->cco = $cco; //con copia oculta
        $request->attachment = $document;
        $params = array(
            'idType' => 2,
            'origin' => 'HEALTH',
            'request' => $request
        );

        $this->request('POST', 'api/notification/send', $params);
    }

    public function sendSms($body, $to)
    {
        $request = new \stdClass();
        $request->to = $to; //para quien "son arreglos"
        $request->body = $body;
        $params = array(
            'idType' => 1,
            'origin' => 'HEALTH',
            'request' => $request
        );

        $this->request('POST', 'api/notification/send', $params);
    }    

    public function enviarSMS( String $telefono, String $mensaje){
        
        $mensaje = $mensaje;
        $phone = '57'.$telefono;
        
        \Log::info($phone);

        $curl = curl_init();
        
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://ejj6rq.api.infobip.com/sms/2/text/advanced",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS =>"{\"messages\":[{\"from\":\"890703\",\"destinations\":[{\"to\":\".$phone.\"}],\"text\":\"$mensaje\",\"deliveryTimeWindow\":{\"from\":{\"hour\":6,\"minute\":0},\"to\":{\"hour\":23,\"minute\":30},\"days\":[\"MONDAY\",\"TUESDAY\",\"WEDNESDAY\",\"THURSDAY\",\"FRIDAY\",\"SATURDAY\",\"SUNDAY\"]}}],\"bulkId\":\"BULK-ID-123-xyz\",\"tracking\":{\"track\":\"SMS\",\"type\":\"MY_CAMPAIGN\"}}",
            CURLOPT_HTTPHEADER => array(
                "Authorization: App 8a5190c537e0cd2a46c7acc05e046447-cf0af015-4817-4b45-91ca-03526a7691d1",
                "Content-Type: application/json",
                "Accept: application/json"
            ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        // echo $response;
        
        \Log::info('sms');
        \Log::info($response);

        return $response;
    }

}
