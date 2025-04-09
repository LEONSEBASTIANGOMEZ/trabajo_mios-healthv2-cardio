<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TypeProgramming;
use App\Services\ServinteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;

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
            'idcita' => 'required|string',
        ]);

        $schedule = Schedule::where('appointment_code', $request->idcita)
        ->first();

        $response = (new ServinteService)->history($request->all());

        if ($response->status['code'] != Response::HTTP_OK) {
            return response()->json($response->status, $response->status['code']);
        }

        $mappings = [
            'codigoespecialidad' => [
                'model' => SpecialityService::pluck('id', 'code')->toArray(),
                'key' => 'specialty_id'
            ],
            'codigoconsultorio' => [
                'model' => ConsultingRoom::pluck('id', 'code')->toArray(),
                'key' => 'consulting_room_id'
            ],
            'codigomedico' => [
                'model' => Doctor::pluck('id', 'code')->toArray(),
                'key' => 'doctor_id'
            ],
            'codigotipoprogramacion' => [
                'model' => TypeProgramming::pluck('id', 'code')->toArray(),
                'key' => 'type_programming_id'
            ],
            'identificacionresponsable' => [
                'model' => Company::pluck('type_id', 'code')->toArray(),
                'key' => 'agreement_type_id'
            ],
            'codigoproductoservicio' => [
                'model' => Procedure::pluck('id', 'code')->toArray(),
                'key' => 'procedure_id'
            ],
            'codigotipocita' => [
                'model' => Resource::where('resource_category_id', 9)
                ->pluck('id', 'code')->toArray(),
                'key' => 'meeting_type_id'
            ],
            'codigoindicadorcita' => [
                'model' => Resource::where('resource_category_id', 7)
                ->pluck('id', 'code')->toArray(),
                'key' => 'procedure_type_id'
            ],
            'modalidad-1' => [
                'model' => Resource::where('resource_category_id', 6)
                ->pluck('name', 'code')->toArray(),
                'key' => 'mode_name'
            ],
            'modalidad-2' => [
                'model' => Resource::where('resource_category_id', 6)
                ->pluck('id', 'code')->toArray(),
                'key' => 'mode_id'
            ],
            'pacientesolicitacita' => [
                'model' => Resource::where('resource_category_id', 8)
                ->pluck('name', 'code')->toArray(),
                'key' => 'pacientesolicitacita_name'
            ]
        ];

        if (count($response->appointmentHistory)) {
            $appointmentHistory = $response->appointmentHistory[0];
            foreach ($appointmentHistory as $key => $value) {
                $response->$key = $value;
                if (isset($mappings[$key])) {
                    if ($key == 'codigoproductoservicio') {
                        $mapping = $mappings[$key];
                        $newKey = $mapping['key'];
                        $response->$newKey = [$mapping['model'][$value]];
                        continue;
                    }

                    $mapping = $mappings[$key];
                    $newKey = $mapping['key'];
                    $isIdentificacionresponsable = $key == 'identificacionresponsable';
                    $response->$newKey = $mapping['model'][$value]
                    ?? ($isIdentificacionresponsable ? 17913 : null);
                    if ($isIdentificacionresponsable && !isset($mapping['model'][$value])) {
                        $response->agreement_type_name = "PARTICULAR";
                    }
                }

                if ($key == 'modalidad') {
                    $mapping = $mappings["$key-1"];
                    $newKey = $mapping['key'];
                    $response->$newKey = $mapping['model'][$value];
                    $mapping = $mappings["$key-2"];
                    $newKey = $mapping['key'];
                    $response->$newKey = $mapping['model'][$value];
                }
            }
        }

        unset($response->appointmentHistory);

        $response->fechasolicitudcita = $schedule->fechasolicitudcita ?? null;
        $response->fechaofrecimientocita = $schedule->fechaofrecimientocita ?? null;
        $response->fechasolicitaasignarcita = $schedule->fechasolicitaasignarcita ?? null;
        $response->procedure_type_id = [$response->procedure_type_id];
        $response->codigoindicadorcita_list = [$response->codigoindicadorcita];
        $response->codigoproductoservicio_list = [$response->codigoproductoservicio];
        $response->codigoconceptofacturacion_list = [$response->codigoconceptofacturacion];

        //Cambio de formato de hora y duración de cita 00:00:00 a 00:00
        if (isset($response->horacita)) {
            $response->horacita = Carbon::parse($response->horacita)->format('H:i');
        }

        if (isset($response->duracioncita)) {
            $response->duracioncita = Carbon::parse($response->duracioncita)->format('H:i');
         }


        return response()->json($response);
    }
}
