<?php

use App\Models\ConsultingroomProcedure;
use App\Models\DoctorProcedure;
use App\Models\Procedure;
use App\Models\TemporalSchedule;
use Illuminate\Support\Facades\DB;

/**
 * Return time
 * @author:  Cesar Cuellar
 * Fecha creación:  2021/12/20
 * @param [type] $request
 * @return array
 */
function GetScheduleAvailableByDay($request)
{
    $filter = array();
    $procedure_id = $request['procedure_id'];
    $timestamp    = $request['timestamp'];
    $Procedure = Procedure::find($procedure_id);
    $duration  = $Procedure->duration;
    $date      = date('Y-m-d', strtotime($timestamp));

    $doctorsId = DoctorProcedure::where('procedure_id', $procedure_id)->get()->pluck('doctor_id');
    $consultingRoomsId = ConsultingroomProcedure::where('procedure_id',$procedure_id)->get()->pluck('consultingRoom_id');
    $filter = [
        ['start', '>=', $timestamp],
        ['state', 11],
        ['campaign_id', $Procedure->speciality_service->campaign_id]
    ];
    if (isset($request['doctor_id'])) {
        if ($request['doctor_id'] != null) {
            $filter[] = ['doctor_id', $request['doctor_id']];
        }
    }

    $TemporalSchedule = TemporalSchedule::where($filter)
        ->where('campaign_id',$Procedure->speciality_service->campaign_id)
        ->whereDate('start', '<=', $date)
        ->whereIn('doctor_id', $doctorsId)
        ->whereIn('consulting_room_id', $consultingRoomsId)
        ->groupBy('start', 'doctor_id', 'speciality_id')
        ->select('start', 'doctor_id', 'speciality_id')
        ->get();

    $response = array();
    foreach ($TemporalSchedule as $value) {
        $datetime_max = date('Y-m-d H:i:s', strtotime($value['start'] . "+ $duration minute"));
        $consulta = TemporalSchedule::where([
            ["doctor_id", $value['doctor_id']],
            ['start', '>=', $value['start']],
            ['start', '<', $datetime_max],
            ['state', 11],
            ['campaign_id', $Procedure->speciality_service->campaign_id]
        ])
            ->groupBy('start')
            ->select('start')
            ->get();
        if (($duration / 5) == sizeof($consulta)) {
            $response[] =  date('H:i:s', strtotime($value['start']));
        }
    }
    return $response;
}
