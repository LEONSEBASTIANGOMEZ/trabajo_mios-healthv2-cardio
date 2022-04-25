<?php

namespace App\Traits;

use GuzzleHttp\Client;
use Exception;
use GuzzleHttp\Exception\RequestException;

trait RequestService
{

    public function request($method, $requestUrl, $formParams = [], $headers = [])
    {

            $client = new Client([
                'verify' => false,
                'base_uri' => $this->baseUri
            ]);

            $headers['api_service'] = 'health';
            if (isset($this->secret)) {
                $headers['Authorization'] = 'Bearer '.$this->secret;
            }
            
            $response = $client->request($method,  $requestUrl,
                [
                    'form_params' => $formParams,
                    'headers' => $headers,
                    'timeout' => 10,
                    'connect_timeout' => 10
                ]
            );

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
}
