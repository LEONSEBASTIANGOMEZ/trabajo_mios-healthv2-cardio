<?php

namespace App\Services;

use GuzzleHttp\Client;

class GraphService
{
    private $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Obtener access_token desde Azure
     * GRAPH_CLIENT_SECRET es el valor secreto del cliente, llave de acceso para enviar correos desde dominios la cardio,
     * su duración es de 365 dias activados desde 19/09/25 por lo que dentro de un año este valor se le debe solicitar renovacion
     * y debe ser actualizado en el env del proyecto
     */
    public function getAccessToken()
    {
        $url = "https://login.microsoftonline.com/" . env('GRAPH_TENANT_ID') . "/oauth2/v2.0/token";

        $response = $this->client->post($url, [
            'verify' => false,
            'form_params' => [
                'client_id' => env('GRAPH_CLIENT_ID'),
                'client_secret' => env('GRAPH_CLIENT_SECRET'), // es el valor secreto del cliente no el client id secret, esta configurado para 365 dias desde 19/09/25
                'scope' => 'https://graph.microsoft.com/.default',
                'grant_type' => 'client_credentials',
            ],
        ]);

        $data = json_decode($response->getBody(), true);
        return $data['access_token'];
    }

    /**
     * Enviar correo usando Graph
     */
    public function sendMail($to, $subject, $body)
    {
        $token = $this->getAccessToken();

        $url = "https://graph.microsoft.com/v1.0/users/" . env('GRAPH_USER_ID') . "/sendMail";

        $mail = [
            "message" => [
                "subject" => $subject,
                "body" => [
                    "contentType" => "HTML",
                    "content" => $body,
                ],
                "toRecipients" => [
                    [
                        "emailAddress" => [
                            "address" => $to,
                        ],
                    ],
                ],
            ],
            "saveToSentItems" => "true",
        ];

        $response = $this->client->post($url, [
            'verify' => false,
            'headers' => [
                'Authorization' => "Bearer $token",
                'Content-Type' => 'application/json',
            ],
            'json' => $mail,
        ]);

        return $response->getStatusCode() === 202;
    }
}
