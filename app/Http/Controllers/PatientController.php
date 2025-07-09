<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ServinteService;
use App\Managers\PatientManager;
use App\Managers\ValidatorManager;
use App\Mail\PatientCreatedNotification;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Exception;

class PatientController extends Controller
{

    /**
     * Registra un nuevo paciente.
     * Realiza validaciones, transforma los datos y los envía a Servinte.
     * Envía una notificación por correo si el registro es exitoso.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param Request $request Datos del paciente
     */
    public function create(Request $request)
    {
        $errors = ValidatorManager::validatePatientCreation($request);
        if (!empty($errors)) {
            return response()->json(['message' => implode("\n", $errors)], 422);
        }

        try {
            $this->calculateAge($request);

            $tipoDocumento = $request->get('tipo');
            $entidad = in_array($tipoDocumento, [
                'CEDULA DE CIUDADANIA',
                'TARJETA DE IDENTIDAD',
                'REGISTRO CIVIL DE NACIMIENTO',
                'MENOR SIN IDENTIFICACION',
                'ADULTO SIN IDENTIFICACION 11',
                'NIT',
                'SALVO CONDUCTO DE PERTENENCIA',
                'CERTIFICADO DE NACIDO VIVO'
            ]) ? 'Registraduría' : 'Consulado';
            $request->merge(['entidadexpidedocumento' => $entidad]);

            $manager = new PatientManager(new ServinteService());
            $response = $manager->createPatient($request->all());

            $this->sendPatientNotification($request);

            return response()->json(['message' => 'Paciente creado correctamente', 'data' => $response], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al registrar paciente', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza los datos de un paciente existente.
     * Realiza validaciones, transforma los datos y los envía a Servinte.
     * Envía una notificación por correo si la actualización es exitosa.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param Request $request
     */
    public function update(Request $request, $id)
    {
        $errors = ValidatorManager::validatePatientUpdate($request);
        if (!empty($errors)) {
            return response()->json(['message' => implode("\n", $errors)], 422);
        }

        try {
            $this->calculateAge($request);

            $manager = new PatientManager(new ServinteService());
            $response = $manager->updatePatient($request->all(), $id);

            $this->sendPatientNotification($request);

            return response()->json(['message' => 'Paciente actualizado correctamente', 'data' => $response], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al editar paciente', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Calcula automáticamente la edad del paciente si no se envía explícitamente.
     * Utiliza la fecha de nacimiento para hacer el cálculo con Carbon.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param request
     * @return void
     */
    private function calculateAge(Request $request)
    {
        if (!$request->has('edad') && $request->filled('fechanacimiento')) {
            $fechaNacimiento = new Carbon($request->fechanacimiento);
            $request->merge(['edad' => $fechaNacimiento->age]);
        }
    }

    /**
     * Envía un correo de notificación al paciente luego de su registro o edición exitosa.
     * El correo incluye la fecha de operación y el nombre del paciente.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/04
     * @param request 
     */
    private function sendPatientNotification(Request $request)
    {
        $correo = $request->input('correoelectronico');
        if (!$correo) return;

        $fecha = Carbon::now()->format('d/m/Y H:i');
        $nombre = trim($request->input('nombre1') . ' ' . $request->input('nombre2') . ' ' . $request->input('apellido1') . ' ' . $request->input('apellido2'));

        $data = [
            'nombre' => $nombre,
            'fecha' => $fecha
        ];

        Mail::to($correo)->send(new PatientCreatedNotification($data));
    }
}
