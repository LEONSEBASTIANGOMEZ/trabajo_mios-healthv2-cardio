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
use App\Models\Resource;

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


    /**
     * Metodo que retorna la info formateada de busqueda de un paciente
     * @author Angie vargas
     * @param $identification
     */
    public function patientInfo(Request $request){
        try {
            $identification = $request->identification;
            $existingPatient = $this->patientManager->checkPatientExistence($identification);
            $validation_patient = !empty($existingPatient) ? $existingPatient : [];
            $data = [];
            // Si se modifica la propiedad toca modificar el formulario en crm
            $categorias = [
                "paises_expiden_documento" => 16,
                "tipos_documentos" => 1,
                "lista_sexo" => 2,
                "lista_nacionalidad" => 12,
                "lista_ocupacion" => 17,
                "lista_pais_residencia" => 13,
                "lista_departamento" => 28,
                "lista_municipio" => 11,
                "lista_localidad" => 14,
                "lista_barrio" => 10,
                "lista_zona_residencia" => 3,
            ];
            
            $opciones_selectores = collect($categorias)->mapWithKeys(function ($idCategoria, $nombre) {
                return [
                    $nombre => Resource::categoryFilter($idCategoria)
                        ->get(["name", "code", "id"])
                        ->toArray()
                ];
            })->toArray();

        

           
            $info_responsable = [
                "tipo_responsable"=> $validation_patient['patienGuardian']['tipo'] ?? "",
                "identificacion_responsable"=> $validation_patient['patienGuardian']['identificacion'] ?? "",
                "nombre_responsable"=> $validation_patient['patienGuardian']['nombre'] ?? "",
                "apellido1_responsable"=> $validation_patient['patienGuardian']['apellido1'] ?? "",
                "apellido2_responsable"=> $validation_patient['patienGuardian']['apellido2'] ?? "",
                "codigoparentesco_responsable"=> $validation_patient['patienGuardian']['codigoparentesco'] ?? "",
                "parentesco_responsable"=> $validation_patient['patienGuardian']['parentesco'] ?? "",
                "telefono_responsable"=> $validation_patient['patienGuardian']['telefono'] ?? "",
                "celular_responsable"=> $validation_patient['patienGuardian']['celular'] ?? "",
            ];

            $data =  array_merge($validation_patient,["opciones_selectores"=>$opciones_selectores]);
            $data =  array_merge($data,$info_responsable);

            return $data;
           
        } catch (Exception $e) {
            
            $errorMessage = $e->getMessage();
            $statusCode = 500;

            if ($e->getCode() >= 400 && $e->getCode() < 500) {
                $statusCode = $e->getCode();
            }

            return response()->json(['message' => 'Error al procesar la solicitud del paciente', 'error' => $errorMessage], $statusCode);
        }
    }

}
