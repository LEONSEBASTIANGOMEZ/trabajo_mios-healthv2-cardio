<?php

namespace App\Services;

use App\Traits\RequestService;
use Exception;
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
        $response = $this->request(
            "POST",
            "/Security/authenticate",
            ["login" => $login, "password" => $password]
        )->getData();
        if (isset($response->token)) {
            return $response->token;
        } else {
            Log::error($response);
            throw new Exception("Error al enviar datos a servinte", Response::HTTP_FAILED_DEPENDENCY);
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
        $this->request("POST", "His/SaveAppointment", $data, [
            "Authorization" => "Bearer $this->token"
        ]);
    }
}
