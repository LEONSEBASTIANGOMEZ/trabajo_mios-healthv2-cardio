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

        $specialties = SpecialityService::pluck('id', 'code')->toArray();
        $consultingRooms = ConsultingRoom::pluck('id', 'code')->toArray();
        $doctors = Doctor::pluck('id', 'code')->toArray();
        $typeProgramming = TypeProgramming::pluck('id', 'code')->toArray();

        if (count($response->appointmentHistory)) {
            $appointmentHistory = $response->appointmentHistory[0];
            foreach ($appointmentHistory as $key => $value) {
                $response->$key = $value;
                switch ($key) {
                    case 'codigoespecialidad':
                        $key ='specialty_id';
                        $response->$key = $specialties[$value];
                        break;
                    case 'codigoconsultorio':
                        $response->$key = $value;
                        $key ='consulting_room_id';
                        $response->$key = $consultingRooms[$value];
                        break;
                    case 'codigomedico':
                        $key ='doctor_id';
                        $response->$key = $doctors[$value];
                        break;
                    case 'codigotipoprogramacion':
                        $key = 'type_programming_id';
                        $response->$key = $typeProgramming[$value];
                        break;
                    default:
                        //
                        break;
                }
            }
        }

        unset($response->appointmentHistory);

        return response()->json($response);
    }
}
