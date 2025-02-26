<?php

namespace App\Managers;

use App\Enums\TimeFrequencies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidatorManager
{
    public static function scheduleRegistry(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required',
            'specialty_id' => 'required|exists:speciality_services,id',
            'consulting_room_id' => 'required|exists:consulting_rooms,id',
            'procedure_id' => 'required|array',
            'procedure_id.*' => 'required|numeric|exists:procedures,id',
            'programming_type_id' => 'exists:resources,id',
            'entity' => 'required|string',
            'mode_id' => 'exists:resources,id',
            'meeting_type_id' => 'exists:resources,id',
            'meeting_sub_type_id' => 'exists:resources,id',
            'observations' => 'string',
            'other_information' => 'string',
            'fechasolicitaasignarcita' => 'required',
            'fechaofrecimientocita' => 'required',
            'fechasolicitudcita' => 'required',
            'motivo' => 'numeric',
            'first_name' => 'required',
            'last_name' => 'required',
            'client_id' => 'required|string',
            'add_minutes' => 'numeric|nullable'
        ]);
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function segmentedReserve(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'agreement_type' => 'required|numeric|exists:resources,id',
            'time_frequency' => 'required',
            'weekdays' => "exclude_unless:time_frequency,".TimeFrequencies::WEEKLY."|array",
            'weekdays.*' => 'required|numeric',
            'number_days' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function extraSchedule(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'startDate' => 'required',
            'startTime' => 'required',
            'noprogramada' => 'required|boolean'
        ]);
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function cancelSchedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idcita' => 'required'
        ], [
            'idcita.required' => 'El código de reserva es requerido.'
        ]);
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public function reserve(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date_format:Y-m-d H:i',
            'programming_type_id' => 'exists:resources,id',
            'procedure_id' => 'required|array',
            'procedure_id.*' => 'required|numeric|exists:procedures,id',
            'specialty_id' => 'required|exists:speciality_services,id',
            'consulting_room_id' => 'required|exists:consulting_rooms,id',
            'client_id' => 'required|string',
        ]);
    }
}
