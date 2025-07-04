<?php

namespace App\Managers;

use App\Services\ServinteService;

class PatientManager
{
    protected $servinteService;

    public function __construct(ServinteService $servinteService)
    {
        $this->servinteService = $servinteService;
    }

    public function createPatient(array $data)
    {
        $payload = array_merge([
            "tipo" => $data["tipo"],
            "identificacion" => $data["identificacion"],
            "nombre1" => $data["nombre1"],
            "apellido1" => $data["apellido1"],
            "sexo" => $data["sexo"],
            "fechanacimiento" => $data["fechanacimiento"],
            "entidadexpidedocumento" => $data["entidadexpidedocumento"] ?? "",
        ], $this->buildSharedPayload($data));

        return $this->servinteService->createPatient($payload);
    }

    public function updatePatient(array $data, $id)
    {
        $payload = $this->buildSharedPayload($data);
        return $this->servinteService->updatePatient($id, $payload);
    }

    private function buildSharedPayload(array $data): array
    {
        $payload = [
            "nombre2" => $data["nombre2"] ?? "",
            "apellido2" => $data["apellido2"] ?? "",
            "edad" => $data["edad"],
            "telefono" => $data["telefono"],
            "celular" => $data["celular"],
            "direccion" => $data["direccion"],
            "correoelectronico" => $data["correoelectronico"],

            "codigobarrioresidencia" => $data["codigobarrioresidencia"],
            "barrioresidencia" => $data["barrioresidencia"],
            "codigozonaresidencia" => $data["codigozonaresidencia"],
            "zonaresidencia" => $data["zonaresidencia"],
            "codigomunicipio" => $data["codigomunicipio"],
            "municipio" => $data["municipio"],

            "codigonacionalidad" => $data["codigonacionalidad"],
            "nacionalidad" => $data["nacionalidad"],

            "codigopaisresidencia" => $data["codigopaisresidencia"],
            "paisresidencia" => $data["paisresidencia"],

            "codigolocalidadresidencia" => $data["codigolocalidadresidencia"],
            "localidadresidencia" => $data["localidadresidencia"],
            "codigopostalresidencia" => $data["codigopostalresidencia"],
            "municipiopostalresidencia" => $data["municipiopostalresidencia"],

            "codigopaisexpedicion" => $data["codigopaisexpedicion"],
            "nombrepaisexpedicion" => $data["nombrepaisexpedicion"],

            "codigoocupacionpaciente" => $data["codigoocupacionpaciente"],
            "ocupacionpaciente" => $data["ocupacionpaciente"],
        ];

        if (!empty($data["tiporesponsable"])) {
            $payload["patienGuardian"] = [
                "tipo" => $data["tiporesponsable"],
                "identificacion" => $data["identificacionresponsable"],
                "nombre" => $data["nombreresponsable"],
                "apellido1" => $data["apellido1responsable"],
                "apellido2" => $data["apellido2responsable"] ?? '',
                "codigoparentesco" => $data["codigoparentescoresponsable"],
                "parentesco" => $data["parentescoresponsable"],
                "telefono" => $data["telefonoresponsable"],
                "celular" => $data["celularresponsable"],
            ];
        }

        return $payload;
    }
}

