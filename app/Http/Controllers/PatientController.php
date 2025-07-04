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
    public function create(Request $request)
    {
        $errors = ValidatorManager::validatePatientCreation($request);
        if (!empty($errors)) {
            return response()->json(['message' => implode("\n", $errors)], 422);
        }

        try {
            $this->calculateAgeIfNeeded($request);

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

    public function update(Request $request, $id)
    {
        $errors = ValidatorManager::validatePatientUpdate($request);
        if (!empty($errors)) {
            return response()->json(['message' => implode("\n", $errors)], 422);
        }

        try {
            $this->calculateAgeIfNeeded($request);

            $manager = new PatientManager(new ServinteService());
            $response = $manager->updatePatient($request->all(), $id);

            $this->sendPatientNotification($request);

            return response()->json(['message' => 'Paciente actualizado correctamente', 'data' => $response], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al editar paciente', 'error' => $e->getMessage()], 500);
        }
    }

    private function calculateAgeIfNeeded(Request $request)
    {
        if (!$request->has('edad') && $request->filled('fechanacimiento')) {
            $fechaNacimiento = new Carbon($request->fechanacimiento);
            $request->merge(['edad' => $fechaNacimiento->age]);
        }
    }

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
