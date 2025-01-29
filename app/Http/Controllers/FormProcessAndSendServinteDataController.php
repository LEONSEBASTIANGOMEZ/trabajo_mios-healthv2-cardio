<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentConfirmation;
use App\Managers\TemporalScheduleManager;
use App\Models\DoctorSchedule;
use App\Services\NotificationService;
use App\Services\ServinteService;
use App\utils\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FormProcessAndSendServinteDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(string $stage, Request $request)
    {
        $validate = Validator::make($request->all(), [
            "doctor_schedule_ids" => "required|array",
            "doctor_schedule_ids.*" => "numeric|exists:doctor_schedules,id"
        ]);
        $durations = DoctorSchedule::with("typeProgramming:id,duration")
        ->whereIn("id", $request->doctor_schedule_ids)
        ->pluck("typeProgramming.duration");
        $totalDuration = Helpers::SumDurations($durations);

        $registerResponse = TemporalScheduleManager::agendaRegistration($request->all());

        $data = [
            "sede" => $request->sede,
            "sexo" => $request->sexo,
            "tipo" => $request->tipo,
            "barrio" => $request->barrio,
            "idcita" => $request->idcita,
            "celular" => $request->celular,
            "empresa" => $request->empresa,
            "nombre1" => $request->nombre1,
            "nombre2" => $request->nombre2,
            "urgente" => $request->urgente,
            "horacita" => $request->horacita,
            "telefono" => $request->telefono,
            "tipocita" => $request->tipocita,
            "apellido1" => $request->apellido1,
            "apellido2" => $request->apellido2,
            "direccion" => $request->direccion,
            "fechacita" => $request->fechacita,
            "localidad" => $request->localidad,
            "municipio" => $request->municipio,
            "ocupacion" => $request->ocupacion,
            "sedenueva" => $request->sedenueva,
            "valorcita" => $request->valorcita,
            "tipousuario" => $request->tipousuario,
            "codigomedico" => $request->codigomedico,
            "codigopostal" => $request->codigopostal,
            "duracioncita" => $totalDuration,
            "nacionalidad" => $request->nacionalidad,
            "noprogramada" => $request->noprogramada,
            "codigorecurso" => $request->codigorecurso,
            "indicadorcita" => $request->indicadorcita,
            "observaciones" => $request->observaciones,
            "identificacion" => $request->identificacion,
            "paisresidencia" => $request->paisresidencia,
            "zonaresidencia" => $request->zonaresidencia,
            "citaasignadapor" => $request->citaasignadapor,
            "fechanacimiento" => $request->fechanacimiento,
            "tiporesponsable" => $request->tiporesponsable,
            "usuarioregistro" => $request->usuarioregistro,
            "citasolorecursos" => $request->citasolorecursos,
            "tipoprogramacion" => $request->tipoprogramacion,
            "consultoriomedico" => $request->consultoriomedico,
            "correoelectronico" => $request->correoelectronico,
            "nombreresponsable" => $request->nombreresponsable,
            "celularresponsable" => $request->celularresponsable,
            "codigoespecialidad" => $request->codigoespecialidad,
            "fechasolicitudcita" => $request->fechasolicitudcita,
            "nivelsocioeconomico" => $request->nivelsocioeconomico,
            "paisexpidedocumento" => $request->paisexpidedocumento,
            "telefonoresponsable" => $request->telefonoresponsable,
            "telefonosolicitante" => $request->telefonosolicitante,
            "observacionesrecurso" => $request->observacionesrecurso,
            "pacientesolicitacita" => $request->pacientesolicitacita,
            "citageneralespecifica" => $request->citageneralespecifica,
            "fechaofrecimientocita" => $request->fechaofrecimientocita,
            "parentescoresponsable" => $request->parentescoresponsable,
            "parentescosolicitante" => $request->parentescosolicitante,
            "codigoproductoservicio" => $request->codigoproductoservicio,
            "codigoubicacionrecurso" => $request->codigoubicacionrecurso,
            "entidadexpidedocumento" => $request->entidadexpidedocumento,
            "fechasolicitaasignarcita" => $request->fechasolicitaasignarcita,
            "identificacionresponsable" => $request->identificacionresponsable,
            "primerapellidoresponsable" => $request->primerapellidoresponsable,
            "segundoapellidoresponsable" => $request->segundoapellidoresponsable,
            "conceptofacturacionservicio" => $request->conceptofacturacionservicio,
            "nombresapellidossolicitante" => $request->nombresapellidossolicitante,
            "tipoidentificacionresponsable" =>$request->tipoidentificacionresponsable
        ];

        $response = (new ServinteService)->createAppointment($data);

        $emailData = $registerResponse["data"];
        $to = [$request["email"]];
        $cc = [];
        $cco = [];
        $subject = 'Confirmación de la cita';
        $body = (new AppointmentConfirmation(
            $emailData['dataClient'],
            $emailData['campaign_id'],
            $emailData['campaign_name'],
            $emailData['room_name'],
            $emailData['start_date'],
            $emailData['procedure_name'],
            $emailData['path_preparation'],
            $emailData['procedureId']
        ))->render();
        $document = [];
        if ($emailData['path_preparation'] != null)
            $document[] = ['file' => Storage::get($emailData['path_preparation']), 'name' => $emailData['path_file_name']];

        try {
            if($request->specialty_id != 10){
                (new NotificationService)->sendEmail($body, $subject, $to, $cc, $cco, $document);
            }
        } catch (\Throwable $th) {
            Log::error('Ocurrio un error al intentar enviar el email: ' . $th);
        }
        dd($response);
        return $response;
    }
}
