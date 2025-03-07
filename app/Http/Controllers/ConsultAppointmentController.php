<?php

namespace App\Http\Controllers;

use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\SpecialityService;
use App\Models\TypeProgramming;
use App\Services\ServinteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ConsultAppointmentController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'identificacion' => 'string|nullable',
            'idcita' => 'required|string',
        ]);

        $response = (new ServinteService)->history($request->all());

        if ($response->status['code'] != Response::HTTP_OK) {
            return response()->json($response->status, $response->status['code']);
        }

        $mappings = [
            'codigoespecialidad' => ['model' => SpecialityService::pluck('id', 'code')->toArray(), 'key' => 'specialty_id'],
            'codigoconsultorio' => ['model' => ConsultingRoom::pluck('id', 'code')->toArray(), 'key' => 'consulting_room_id'],
            'codigomedico' => ['model' => Doctor::pluck('id', 'code')->toArray(), 'key' => 'doctor_id'],
            'codigotipoprogramacion' => ['model' => TypeProgramming::pluck('id', 'code')->toArray(), 'key' => 'type_programming_id'],
        ];

        if (count($response->appointmentHistory)) {
            $appointmentHistory = $response->appointmentHistory[0];
            foreach ($appointmentHistory as $key => $value) {
                $response->$key = $value;
                if (isset($mappings[$key])) {
                    $mapping = $mappings[$key];
                    $newKey = $mapping['key'];
                    if (isset($mapping['model'][$value])) {
                        $response->$newKey = $mapping['model'][$value];
                    }
                }
            }
        }

        unset($response->appointmentHistory);

        return response()->json($response);
    }
}
