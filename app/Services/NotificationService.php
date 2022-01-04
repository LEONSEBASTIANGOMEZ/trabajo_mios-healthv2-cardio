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
        
        $phone = '57'.$telefono;


        \Log::info($phone);

        $post['to'] = array($telefono);
        $post['text'] = $mensaje;
        $post['from'] = "Montechelo";
        #$post['dlr-url'] = "http://mi.server.com/notifica.php?idenvio=7584&remitente=%p&tel=%P&estado=%d";
        $user ="Montechelo";
        $password ="XLzu88@!";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://omni-sms.montechelo.com.co/Api/rest/message");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post));
        curl_setopt($ch, CURLOPT_HTTPHEADER,
        array(
        "Accept: application/json",
        "Authorization: Basic ".base64_encode($user.":".$password)));
        $result = curl_exec ($ch);

        \Log::info($user);
        \Log::info($password);
        \Log::info(base64_encode($user.":".$password));
        \Log::info($result);

        return $result;

    }

}
