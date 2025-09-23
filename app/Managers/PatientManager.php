<?php

namespace App\Managers;

use App\Mail\PatientNotification;
use App\Services\NotificationService;
use App\Services\GraphService;
use App\Services\ServinteService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PatientManager
{
    protected $servinteService;

    public function __construct(ServinteService $servinteService)
    {
        $this->servinteService = $servinteService;
    }

    /**
     * Consulta la existencia de un paciente en Servinte.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/09/08
     */
    public function checkPatientExistence(string $identificacion): ?array
    {
        return $this->servinteService->getPatientupdateid($identificacion);
    }
    
    /**
     * Centraliza la lógica de guardar/editar un paciente en Servinte.
     * Determina si es una creación o una actualización y ajusta los datos
     * según las reglas de inmutabilidad para la edición.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/09/08
     * @param array 
     */
    public function savePatientServinte(array $data, ?array $existingPatient): array
    {
        if ($existingPatient && !empty($existingPatient["data"])) {
            $data = $this->applyImmutableFields($data, $existingPatient["data"]);
        }

        $payload = $this->buildSharedPayload($data);

        return $this->servinteService->sendPatient($payload);
    }

    /**
     * Aplica la lógica de campos inmutables para la edición de un paciente.
     * Conserva los valores originales de los campos que no se pueden modificar.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/09/08
     * @param array
     */
    private function applyImmutableFields(array $newData, array $originalData): array
    {
        $immutableFields = [
            "identificacion", "nombre1", "nombre2", "apellido1", "apellido2", "sexo", "fechanacimiento"
        ];

        foreach ($immutableFields as $field) {
            if (isset($originalData[$field])) {
                $newData[$field] = $originalData[$field];
            }
        }

        return $newData;
    }

    /**
     * Construye el payload común para creación/edición de pacientes.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/09/08
     * @param array
     */
    private function buildSharedPayload(array $data): array
    {
        return [
            "tipo" => $data["tipo"],
            "identificacion" => $data["identificacion"],
            "nombre1" => $data["nombre1"],
            "nombre2" => $data["nombre2"] ?? null,
            "apellido1" => $data["apellido1"],
            "apellido2" => $data["apellido2"] ?? null,
            "sexo" => $data["sexo"],
            "fechanacimiento" => !empty($data["fechanacimiento"])
                ? Carbon::parse(str_replace('/', '-', $data["fechanacimiento"]))->format('Y-m-d')
                : null,
            "entidadexpidedocumento" => $data["entidadexpidedocumento"] ?? null,
            "municipio" => $data["municipio"] ?? null,
            "barrio" => $data["barrio"] ?? null,
            "nacionalidad" => $data["nacionalidad"] ?? null,
            "paisresidencia" => "169", // Colombia
            "localidad" => $data["localidad"] ?? null,
            "codigopostal" => $data["codigopostal"] ?? null,
            "paisexpidedocumento" => $data["paisexpidedocumento"] ?? null,
            "ocupacion" => $data["ocupacion"] ?? null,
            "tipoidentificacionresponsable" => $data["tipoidentificacionresponsable"] ?? null,
            "identificacionresponsable" => $data["identificacionresponsable"] ?? null,
            "nombreresponsable" => $data["nombreresponsable"] ?? null,
            "primerapellidoresponsable" => $data["primerapellidoresponsable"] ?? null,
            "segundoapellidoresponsable" => $data["segundoapellidoresponsable"] ?? null,
            "parentescoresponsable" => $data["parentescoresponsable"] ?? null,
            "telefonoresponsable" => $data["telefonoresponsable"] ?? null,
            "celularresponsable" => $data["celularresponsable"] ?? null,
            "telefono" => $data["telefono"] ?? null,
            "celular" => $data["celular"],
            "direccion" => $data["direccion"] ?? null,
            "correoelectronico" => $data["correoelectronico"],
            "zonaresidencia" => $data["zonaresidencia"] ?? null,
            "diligenciohabeasdata" => $data["diligenciohabeasdata"] ?? null,
            "autorizarecibircorreoselectronicos" => $data["autorizarecibircorreoselectronicos"] ?? null,
            "autorizarecibirnotificacionestelefono" => $data["autorizarecibirnotificacionestelefono"] ?? null,
            "usuarioregistro" => $data["usuarioregistro"] ?? null,
            "sede" => $data["sede"],
        ];
    }

    /**
     * Envía un correo de confirmación al paciente cuando su información
     * ha sido procesada en la plataforma.
     * @author Yulisa Jiménez
     * Fecha de creación: 2025/09/10
     * @param array
     */
    public static function setAndSendPatientEmail(string $email, array $data)
    {
        $graphService = new GraphService;
        $subject = 'Confirmación de sus datos como paciente';
        $body = (new PatientNotification($data))->render();

        try {
            $graphService->sendMail($email, $subject, $body);
        } catch (Exception $e) {
            Log::error('Ocurrió un error al intentar enviar el email de paciente: ' . $e->getMessage());
            throw new Exception(json_encode([
                "message" => "Ocurrió un error al intentar enviar el email de paciente",
                "error"   => $e->getMessage()
            ]), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
