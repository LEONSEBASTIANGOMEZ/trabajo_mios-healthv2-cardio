<?php

namespace App\Services;

use App\Traits\RequestService;
use Exception;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class ServinteService
{
    use RequestService;

    public $baseUri;
    public $token;

    public function __construct()
    {
        $this->baseUri = config('services.servinte.base_uri');
        $login = config('services.servinte.credentials.login');
        $password = config('services.servinte.credentials.password');
        $this->token = $this->login($login, $password);
    }

    /**
     * Login en servinte
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $login
     * @param string $password
     * @return string
     */
    private function login(string $login, string $password) : string
    {
        try {
            $response = $this->request(
                "POST",
                "/api/v1/Security/authenticate",
                ["login" => $login, "password" => $password],
                ["Content-Type" => "application/json"]
            );
            if (isset($response->info)) {
                return $response->info["token"];
            } else {
                Log::error($response);
                throw new Exception("Error al enviar datos a servinte", Response::HTTP_FAILED_DEPENDENCY);
            }
        } catch (ClientException $ce) {
            dd($ce->getResponse()->getBody()->getContents());
        }
    }

    /**
     * Undocumented function
     *
     * @param array $data
     * @return void
     */
    public function createAppointment(array $data)
    {
        $this->request("POST", "/api/v1/His/SaveAppointment", $data, [
            "Authorization" => "Bearer $this->token",
            "Content-Type" => "application/json"
        ]);
    }
}
