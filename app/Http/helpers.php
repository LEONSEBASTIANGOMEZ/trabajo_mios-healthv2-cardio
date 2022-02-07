<?php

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

    $filter = [
        ['start', '>=', $timestamp],
        ['state', 11],
        ['speciality_id', $Procedure->speciality_id]
    ];
    if (isset($request['doctor_id'])) {
        if ($request['doctor_id'] != null) {
            $filter[] = ['doctor_id', $request['doctor_id']];
        }
    }

    $TemporalSchedule = TemporalSchedule::where($filter)
        ->whereDate('start', '<=', $date)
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
            ['speciality_id', $value['speciality_id']]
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
