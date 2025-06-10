<?php

use App\Models\ConsultingroomProcedure;
use App\Models\DoctorProcedure;
use App\Models\Procedure;
use App\Models\TemporalSchedule;
use Illuminate\Support\Facades\DB;
use App\utils\GlobalVariableUtil;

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


/**
 * Generacion plantilla de correo 
 */
function paramsEmail($dataClient,$campaign_id,$campaign_name,$room_name,$start,$procedure_name,$path_preparation,$path_file_name,$procedure_id){
    date_default_timezone_set("America/Bogota");
    $now = new \DateTime();

    $textTime = $campaign_id == 2 ? '<br>Favor llegar 30 minutos antes de la hora' : '';


    $params = '<div><p>Bogotá, ' . $now->format('d-m-Y') . ' </p><br><p>Señor(a)<br><br><b>' . $dataClient['first_name'] . ' ' . $dataClient['last_name'] . '</b>
    <br><br>Reciba un cordial saludo, la presente es con el fin de remitir la preparación para su cita de ' . $procedure_name . ' agendada para el día ' . $start . ',
     procedimiento que se efectuará en la dirección La cardio - Cl. 163a #13B-60, Bogotá ' . $room_name . '.<br>
     <br>Los pacientes que presenten alguna de estas condiciones deben venir con un acompañante adulto durante su atención.
     <ul>
        <li>Paciente con algún dispositivo para caminar (bastón, muletas,caminador,silla de ruedas).</li>
        <li>Paciente menor de 5 años y mayor de 65 años.</li>
        <li>Paciente con limitación física.</li>
        <li>Mujeres en último trimestre de gestación</li>
     </ul>
     <br>'. $textTime;

    $params1 = '<br><br>Por favor tener en cuenta las indicaciones que se encuentran en el PDF anexo al correo.';
    $params2 = '<br><br>Gracias por elegirnos.<br>' . $campaign_name.'</p></div>';

    $paramsTeleConsulta = '<div><p>Bogotá, ' . $now->format('d-m-Y') . ' </p><br><p>Señor(a)<br><br><b>' . $dataClient['first_name'] . ' ' . $dataClient['last_name'] . '</b>
    <br><br>Reciba un cordial saludo, la presente es con el fin de remitir la preparación para su cita de ' . $procedure_name . ' agendada para el día ' . $start . ', procedimiento que se efectuará por Teleconsulta'. '.<br>
    <br>Los pacientes que presenten alguna de estas condiciones deben venir con un acompañante adulto durante su atención.
    <ul>
    <li>Paciente con algún dispositivo para caminar (bastón, muletas,caminador,silla de ruedas).</li>
    <li>Paciente menor de 5 años y mayor de 65 años.</li><li>Paciente con limitación física.</li>
    <li>Mujeres en último trimestre de gestación</li>
    </ul>
    <br>';

    $paramsTeleConsulta1 = '<br><br>Por favor tener en cuenta las indicaciones que se encuentran en el PDF anexo al correo.';
    $paramsTeleConsulta2 = '<br><br>Gracias por elegirnos.<br>' . $campaign_name .'</p></div>';

    if ($path_preparation!=  null) {
        $document[] = ['file' => Storage::get($path_preparation), 'name' => $path_file_name];
        if($procedure_id == GlobalVariableUtil::TELECONSULTA){
            $params = '';
            $params = $paramsTeleConsulta.$paramsTeleConsulta1.$paramsTeleConsulta2;
        } else {
            $params = $params.$params1.$params2;
        }
    }else {
        $document[] = [];
        if($procedure_id == GlobalVariableUtil::TELECONSULTA){
            $params = '';
            $params = $paramsTeleConsulta.$paramsTeleConsulta1.$paramsTeleConsulta2;
        } else {
            $params = $params.$params2;
        }
    }


    return $data = [
        'params' =>  $params,
        'document' => $document
    ];
}
