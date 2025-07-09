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
    
     /**
     * Envía los datos del paciente para creación a Servinte.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param array $data
     * @return array
     */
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
    
     /**
     * Envía los datos del paciente para actualización a Servinte.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param array $data
     * @param int $id
     * @return array
     */
    public function updatePatient(array $data, $id)
    {
        $payload = $this->buildSharedPayload($data);
        return $this->servinteService->updatePatient($id, $payload);
    }
    
    /**
     * Construye el payload común para creación o edición de pacientes con campos compartidos.
     * Incluye dirección, contacto, nacionalidad, ocupación y responsable si aplica.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param array $data 
     * @return array 
     */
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

