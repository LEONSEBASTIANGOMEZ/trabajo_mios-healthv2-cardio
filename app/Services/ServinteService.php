<?php

namespace App\Services;

use App\Traits\RequestService;
use Exception;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;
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
    }

    /**
     * Crea una cita en Servinte
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param array $data
     * @return array|object
     */
    public function createAppointment(array $data)
    {
        try {
            $payload = [
                "sede" => $data["sede"],
                "sexo" => $data["sexo"],
                "tipo" => $data["tipo"],
                "barrio" => $data["barrio"],
                "idcita" => $data["idcita"] ?? null,
                "celular" => $data["celular"],
                "empresa" => $data["empresa"]
                ?? $data["identificacionresponsable"] ?? $data['identificacion'],
                "nombre1" => $data["nombre1"],
                "nombre2" => $data["nombre2"] ?? null,
                "urgente" => $data["urgente"] ?? null,
                "horacita" => $data["horacita"],
                "telefono" => $data["telefono"],
                "tipocita" => $data["tipocita"],
                "apellido1" => $data["apellido1"],
                "apellido2" => $data["apellido2"] ?? null,
                "direccion" => $data["direccion"],
                "fechacita" => $data["fechacita"],
                "localidad" => $data["localidad"],
                "municipio" => $data["municipio"],
                "ocupacion" => $data["ocupacion"],
                "sedenueva" => $data["sedenueva"] ?? null,
                "valorcita" => (string) ($data['valorcita'] ?? null),
                "tipousuario" => $data["tipousuario"],
                "codigomedico" => $data["codigomedico"],
                "codigopostal" => $data["codigopostal"] ?? null,
                "duracioncita" => $data["totalDuration"],
                "nacionalidad" => $data["nacionalidad"],
                "noprogramada" => $data["noprogramada"] ?? null, // TODO para las citas extras
                "codigorecurso" => $data["codigorecurso"] ?? null,
                "indicadorcita" => $data["indicadorcita"][0],
                "observaciones" => $data["observaciones"],
                "identificacion" => $data["identificacion"],
                "paisresidencia" => $data["paisresidencia"],
                "zonaresidencia" => $data["zonaresidencia"],
                "citaasignadapor" => $data["citaasignadapor"],
                "fechanacimiento" => $data["fechanacimiento"],
                "tiporesponsable" => $data["tiporesponsable"],
                "usuarioregistro" => $data["usuarioregistro"] ?? null,
                "citasolorecursos" => $data["citasolorecursos"] ?? null,
                "tipoprogramacion" => $data["tipoprogramacion"],
                "consultoriomedico" => $data["consultoriomedico"],
                "correoelectronico" => $data["correoelectronico"],
                "nombreresponsable" => $data["nombreresponsable"] ?? null,
                "celularresponsable" => $data["celularresponsable"] ?? null,
                "codigoespecialidad" => $data["codigoespecialidad"],
                "fechasolicitudcita" => $data["fechasolicitudcita"],
                "nivelsocioeconomico" => $data["nivelsocioeconomico"],
                "paisexpidedocumento" => $data["paisexpidedocumento"] ?? null,
                "telefonoresponsable" => $data["telefonoresponsable"] ?? null,
                "telefonosolicitante" => $data["telefonosolicitante"] ?? null,
                "observacionesrecurso" => $data["observacionesrecurso"] ?? null,
                "pacientesolicitacita" => $data["pacientesolicitacita"],
                "citageneralespecifica" => $data["citageneralespecifica"],
                "fechaofrecimientocita" => $data["fechaofrecimientocita"],
                "parentescoresponsable" => $data["parentescoresponsable"] ?? null,
                "parentescosolicitante" => $data["parentescosolicitante"] ?? null,
                "codigoproductoservicio" => $data["codigoproductoservicio"][0],
                "codigoubicacionrecurso" => $data["codigoubicacionrecurso"] ?? null,
                "entidadexpidedocumento" => $data["entidadexpidedocumento"] ?? null,
                "fechasolicitaasignarcita" => $data["fechasolicitaasignarcita"],
                "identificacionresponsable" => $data["identificacionresponsable"] ?? null,
                "primerapellidoresponsable" => $data["primerapellidoresponsable"] ?? null,
                "segundoapellidoresponsable" => $data["segundoapellidoresponsable"] ?? null,
                "conceptofacturacionservicio" => $data["conceptofacturacionservicio"][0],
                "nombresapellidossolicitante" => $data["nombresapellidossolicitante"] ?? null,
                "tipoidentificacionresponsable" =>$data["tipoidentificacionresponsable"] ?? null
            ];
            return $this->request("POST", "/api/v1/His/SaveAppointment", $payload, [
                "Authorization" => "Bearer $this->token",
                "Content-Type" => "application/json"
            ]);
        } catch (RequestException $re) {
            Log::error($re->getResponse()->getBody()->getContents());
            throw new Exception(
                json_encode([
                    "message" => "Error al enviar datos a servinte",
                    "error" => $re->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_FAILED_DEPENDENCY
            );
        } catch (ServerException $se) {
            Log::error($se->getResponse()->getBody()->getContents());
            throw new Exception(
                json_encode([
                    "message" => "Error al enviar datos a servinte",
                    "error" => $se->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_FAILED_DEPENDENCY
            );
        }
    }

    public function cancelAppointment(array $data)
    {
        try{
            $payload = [
                "appointmentDocument" => $data["appointmentDocument"],
                "cancellationReason" => $data["cancellationReason"],
                "cancellationPersonName" => $data["cancellationPersonName"],
                "cancellationObservation" => $data["cancellationObservation"],
                "location" => $data["location"],
                "appointment_type" => $data["appointment_type"],
                "userCancel" => $data["userCancel"]
            ];

            return $this->request("POST", "/api/v1/His/CancelAppointment", $payload, [
                "Authorization" => "Bearer $this->token",
                "Content-Type" => "application/json"
            ]);
        } catch (RequestException $re) {
            Log::error($re->getResponse()->getBody()->getContents());
            throw new Exception(
                json_encode([
                    "message" => "Error al enviar datos a servinte",
                    "error" => $re->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_FAILED_DEPENDENCY
            );
        }
    }

    public function history(array $data)
    {
        $payload = [
            "identificacion" => null,
            "idcita" => $data["idcita"]
        ];
        return $this->request("POST", "/api/v1/His/RetrievePatientAppointmentHistory", $payload, [
            "Authorization" => "Bearer $this->token",
            "Content-Type" => "application/json"
        ]);
    }
    /**
     * Actualiza los datos de una cita existente.
     * @author Yulisa Jiménez Ramos
     * @param array $data
     * @return array|object
     */
    public function actualizarCita(array $data)
    {

        try{
            return $this->request("POST", "/api/v1/His/UpdateAppointment", $data, [
                "Authorization" => "Bearer $this->token",
                "Content-Type"  => "application/json"
            ]);
            
        } catch (RequestException $re) {
            
        }

       
    }
}
