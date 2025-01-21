<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Services\ServinteService;
use App\utils\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FormProcessAndSendServinteDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $validate = Validator::make($request->all(), [
            "doctor_schedule_ids" => "required|array",
            "doctor_schedule_ids.*" => "numeric|exists:doctor_schedules,id"
        ]);
        $durations = DoctorSchedule::with("typeProgramming:id,duration")
        ->whereIn("id", $request->doctor_schedule_ids)
        ->pluck("typeProgramming.duration");
        $totalDuration = Helpers::SumDurations($durations);

        $data = [
            "tipo" => "string",
            "identificacion" => "string",
            "nombre1" => "string",
            "nombre2" => "string",
            "apellido1" => "string",
            "apellido2" => "string",
            "sexo" => "string",
            "fechanacimiento" => "string",
            "municipio" => "string",
            "barrio" => "string",
            "nacionalidad" => "string",
            "paisresidencia" => "string",
            "localidad" => "string",
            "codigopostal" => "string",
            "paisexpidedocumento" => "string",
            "entidadexpidedocumento" => "string",
            "ocupacion" => "string",
            "tipoidentificacionresponsable" => "string",
            "identificacionresponsable" => "string",
            "nombreresponsable" => "string",
            "primerapellidoresponsable" => "string",
            "segundoapellidoresponsable" => "string",
            "parentescoresponsable" => "string",
            "telefonoresponsable" => "string",
            "celularresponsable" => "string",
            "telefono" => "string",
            "celular" => "string",
            "direccion" => "string",
            "correoelectronico" => "string",
            "zonaresidencia" => "string",
            "tipousuario" => "string",
            "nivelsocioeconomico" => "string",
            "citaasignadapor" => "string",
            "tipocita" => "string",
            "empresa" => "string",
            "conceptofacturacionservicio" => "string",
            "codigoproductoservicio" => "string",
            "valorcita" => "string",
            "codigoespecialidad" => "string",
            "codigomedico" => "string",
            "fechacita" => "string",
            "fechasolicitaasignarcita" => "string",
            "fechaofrecimientocita" => "string",
            "fechasolicitudcita" => "string",
            "horacita" => "string",
            "duracioncita" => $totalDuration,
            "consultoriomedico" => "string",
            "tipoprogramacion" => "string",
            "observaciones" => "string",
            "sede" => "string",
            "sedenueva" => "string",
            "idcita" => "string",
            "urgente" => "string",
            "noprogramada" => "string",
            "citasolorecursos" => "string",
            "codigorecurso" => "string",
            "codigoubicacionrecurso" => "string",
            "observacionesrecurso" => "string",
            "usuarioregistro" => "string",
            "tiporesponsable" => "string",
            "citageneralespecifica" => "string",
            "indicadorcita" => "string",
            "pacientesolicitacita" => "string",
            "nombresapellidossolicitante" => "string",
            "parentescosolicitante" => "string",
            "telefonosolicitante" => "string"
        ];

        $response = (new ServinteService)->createAppointment($data);
        dd($response);
        return $response;
    }
}
