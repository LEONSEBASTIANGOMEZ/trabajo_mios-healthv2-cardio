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


    /** Daniel Martinez Vargas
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

    /** Daniel Martinez Vargas
     * Servicio que permite el envio de sms utilizando el API de notifications
     * @param $parts
     * @param $body
     * @param $to
     */
    public function sendSms($to, $body, $parts)
    {
        $request = new \stdClass();
        $request->to = $to; //para quien "son arreglos"
        $request->body = $body;
        $request->parts = $parts;
        $params = array(
            'idType' => 1,
            'origin' => 'CYM_SMS',
            'request' => $request
        );

        $this->request('POST', 'api/notification/send', $params);

    }

    /** Daniel Martinez Vargas
     * Servicio que permite el envio de sms utilizando el API de notifications
     * @param $parts
     * @param $body
     * @param $to
     */
    public function sendSmsMasive($to, $body, $parts)
    {
        $request = new \stdClass();
        $request->to = $to; //para quien "son arreglos"
        $request->body = $body;
        $request->parts = $parts;
        $params = array(
            'idType' => 1,
            'origin' => 'CYM_SMS',
            'request' => $request
        );

        $this->request('POST', 'api/notification/sendMasive', $params);

    }

}
