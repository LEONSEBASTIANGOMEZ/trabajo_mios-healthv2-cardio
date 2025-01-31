<?php

namespace App\Traits;

use GuzzleHttp\Client;
use Exception;
use GuzzleHttp\Exception\RequestException;

trait RequestService
{

    /**
     * Undocumented function
     *
     * @param string $method
     * @param string $requestUrl
     * @param array $formParams
     * @param array $headers
     * @return array|object
     */
    public function request($method, $requestUrl, $formParams = [], $headers = [])
    {
            $client = new Client([
                'verify' => false,
                'base_uri' => $this->baseUri
            ]);

            if (isset($this->secret)) {
                $headers['Authorization'] = 'Bearer '.$this->secret;
            }

            $options = [
                'headers' => $headers,
                'timeout' => 10,
                'connect_timeout' => 100
            ];

            if (isset($headers['Content-Type']) && $headers['Content-Type'] == 'application/json') {
                $options["json"] = $formParams;
            } else {
                $options["form_params"] = $formParams;
            }

            $response = $client->request($method,  $requestUrl, $options);

            $arr = json_decode($response->getBody()->getContents(),true);

            if(is_array($arr)){
                $object = (object)[];
                foreach ($arr as $key => $value) {
                    $object->{$key} = $value;
                }
                return $object;
            }
            return $response->getBody()->getContents();
    }
    /**
     * json en el cuerpo de la peticion
     */
    public function jsonRequest($method, $requestUrl, $formParams = [], $headers = [])
    {
        try {
            $client = new Client([
                'verify' => false,
                'base_uri' => $this->baseUri
            ]);
            if (isset($this->secret)) {
                $headers['Authorization'] = 'Bearer '.$this->secret;
            }

            $response = $client->request($method, env('LOCAL') ? 'public/' . $requestUrl : $requestUrl,
                [
                    'json' => $formParams,
                    'headers' => $headers,
                    'timeout' => 600,
                    'connect_timeout' => 10
                ]
            );
            return json_decode($response->getBody()->getContents());
        } catch (\Throwable $e) {
            \Log::error($e->getMessage());
            return $e->getMessage();
        }
    }
}
