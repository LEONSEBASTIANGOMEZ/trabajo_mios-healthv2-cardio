<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ServinteService;
use App\Managers\PatientManager;
use App\Managers\ValidatorManager;
use App\Mail\PatientNotification;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class PatientController extends Controller
{
    protected $patientManager;

    public function __construct(PatientManager $patientManager)
    {
        $this->patientManager = $patientManager;
    }

    /**
     * Maneja la creación o actualización de un paciente.
     * Consulta si el paciente existe y, basado en eso, aplica las reglas de
     * validación y el proceso de guardado o actualización en Servinte.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/09/05
     * @param Request $request
     */
    public function createOrUpdatePatient(Request $request)
    {
        try {
            $patientId = $request->input('identificacion');
            if (!$patientId) {
                return response()->json(['message' => 'La identificación del paciente es obligatoria.'], 422);
            }

            $existingPatient = $this->patientManager->checkPatientExistence($patientId);
            $isUpdate = !empty($existingPatient);

            $validationErrors = $isUpdate
                ? ValidatorManager::validatePatientUpdate($request)
                : ValidatorManager::validatePatientCreation($request);

            if (!empty($validationErrors)) {
                return response()->json(['message' => implode("\n", $validationErrors)], 422);
            }

            $tipoDocumento = $request->get('tipo');
            $entidad = in_array($tipoDocumento, ['CC', 'TI', 'RC', 'MS', 'AS', 'NIT', 'SC', 'CN'])
                ? 'REGISTRADURIA'
                : 'CONSULADO';
            $request->merge(['entidadexpidedocumento' => $entidad]);

            $response = $this->patientManager->savePatientServinte($request->all(), $existingPatient);

            $operation = $response['operation'] ?? null;

            switch ($operation) {
                case 'I':
                    $message = 'Paciente creado correctamente';
                    $statusCode = Response::HTTP_CREATED;
                    break;

                case 'A':
                    $message = 'Paciente actualizado correctamente';
                    $statusCode = Response::HTTP_OK;
                    break;

                default:
                    $message = 'Operación de paciente procesada correctamente';
                    $statusCode = Response::HTTP_OK;
                    break;
            }

            $this->sendPatientNotification($request);

            return response()->json(['message' => $message, 'data' => $response], $statusCode);
        } catch (Exception $e) {

            $errorMessage = $e->getMessage();
            $statusCode = 500;

            if ($e->getCode() >= 400 && $e->getCode() < 500) {
                $statusCode = $e->getCode();
            }

            return response()->json(['message' => 'Error al procesar la solicitud del paciente', 'error' => $errorMessage], $statusCode);
        }
    }

    /**
     * Envía un correo de notificación al paciente luego de su registro/edición exitosa.
     * El correo incluye la fecha de operación y el nombre del paciente.
     * @author Yulisa Jiménez
     * Fecha de modificación: 2025/09/10
     * @param Request
     */
    private function sendPatientNotification(Request $request)
    {
        $correo = $request->input('correoelectronico');
        if (!$correo) return;

        $fecha = now()->format('d/m/Y H:i');
        $nombre = trim(
            ($request->input('nombre1') ?: '') . ' ' .
                ($request->input('nombre2') ?: '') . ' ' .
                ($request->input('apellido1') ?: '') . ' ' .
                ($request->input('apellido2') ?: '')
        );

        $data = [
            'nombre' => $nombre,
            'fecha'  => $fecha,
        ];

        PatientManager::setAndSendPatientEmail($correo, $data);
    }

}
