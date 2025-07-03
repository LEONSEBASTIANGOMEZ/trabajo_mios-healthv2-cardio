<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ServinteService;
use App\Managers\PatientManager;
use App\Managers\ValidatorManager;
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
           if (!$request->has('edad') && $request->filled('fechanacimiento')) {
                $fechaNacimiento = new Carbon($request->fechanacimiento);
                $request->merge(['edad' => $fechaNacimiento->age]);
            }

            
            $tipoDocumento = $request->get('tipo');
            $entidad = in_array($tipoDocumento, ['CEDULA DE CIUDADANIA', 'TARJETA DE IDENTIDAD', 'REGISTRO CIVIL DE NACIMIENTO',
            'MENOR SIN IDENTIFICACION', 'ADULTO SIN IDENTIFICACION 11', 'NIT', 'SALVO CONDUCTO DE PERTENENCIA', 'CERTIFICADO DE NACIDO VIVO' ]) ? 'Registraduría' : 'Consulado';
            $request->merge(['entidadexpidedocumento' => $entidad]);

            $manager = new PatientManager(new ServinteService());
            $response = $manager->createPatient($request->all());

            return response()->json(['message' => 'Paciente creado correctamente', 'data' => $response], 201);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error al registrar paciente', 'message' => $e->getMessage()], 500);
        }
    }
}
