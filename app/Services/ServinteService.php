<?php

namespace App\Services;

use App\Traits\RequestService;
use Exception;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\TypeProgramming;
use App\Models\Company;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\PendingCancellation;
use Carbon\Carbon;

class ServinteService
{
    use RequestService;

    public $baseUri;
    public $token;

    public function __construct()
    {
        $this->baseUri = env("SERVINTE_SERVICES_BASE_URI");
        $login = env("SERVINTE_LOGIN");
        $password = env("SERVINTE_PASSWORD");
        $this->token = $this->login($login, $password);
    }

    /**
     * Login en servinte
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $login
     * @param string $password
     * @return string
     */
    private function login(string $login, string $password): string
    {
        $response = $this->request(
            "POST",
            "/api/v1/Security/authenticate",
            ["login" => $login, "password" => $password],
            ["Content-Type" => "application/json"]
        );
        if (isset($response->info)) {
            return $response->info["token"];
        } else {
            Log::error($response);
            throw new Exception("Error al enviar datos a servinte", Response::HTTP_FAILED_DEPENDENCY);
        }
    }

    /**
     * Crea una cita en Servinte
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param array $data
     * @return array|object
     */
    public function createAppointment(array $data)
    {
        try {
            $payload = [
                "sede" => $data["sede"],
                "sexo" => $data["sexo"],
                "tipo" => $data["tipo"],
                "barrio" => $data["barrio"],
                "idcita" => $data["idcita"] ?? null,
                "celular" => $data["celular"],
                "empresa" => $data["empresa"]
                    ?? $data["identificacionresponsable"] ?? $data['identificacion'],
                "nombre1" => $data["nombre1"],
                "nombre2" => $data["nombre2"] ?? null,
                "urgente" => $data["urgente"] ?? null,
                "horacita" => $data["horacita"],
                "telefono" => $data["telefono"],
                "tipocita" => $data["tipocita"],
                "apellido1" => $data["apellido1"],
                "apellido2" => $data["apellido2"] ?? null,
                "direccion" => $data["direccion"],
                "fechacita" => $data["fechacita"],
                "localidad" => $data["localidad"],
                "municipio" => $data["municipio"],
                "ocupacion" => $data["ocupacion"],
                "sedenueva" => $data["sedenueva"] ?? null,
                "valorcita" => (string) ($data['valorcita'] ?? null),
                "tipousuario" => $data["tipousuario"],
                "codigomedico" => $data["codigomedico"],
                "codigopostal" => $data["codigopostal"] ?? null,
                "duracioncita" => $data["totalDuration"],
                "nacionalidad" => $data["nacionalidad"],
                "noprogramada" => $data["noprogramada"] ?? null, // TODO para las citas extras
                "codigorecurso" => $data["codigorecurso"] ?? null,
                "indicadorcita" => $data["indicadorcita"][0],
                "observaciones" => $data["observaciones"],
                "identificacion" => $data["identificacion"],
                "paisresidencia" => $data["paisresidencia"],
                "zonaresidencia" => $data["zonaresidencia"],
                "citaasignadapor" => $data["citaasignadapor"],
                "fechanacimiento" => $data["fechanacimiento"],
                "tiporesponsable" => $data["tiporesponsable"],
                "usuarioregistro" => $data["usuarioregistro"] ?? null,
                "citasolorecursos" => $data["citasolorecursos"] ?? null,
                "tipoprogramacion" => $data["tipoprogramacion"],
                "consultoriomedico" => $data["consultoriomedico"],
                "correoelectronico" => $data["correoelectronico"],
                "nombreresponsable" => $data["nombreresponsable"] ?? null,
                "celularresponsable" => $data["celularresponsable"] ?? null,
                "codigoespecialidad" => $data["codigoespecialidad"],
                "fechasolicitudcita" => $data["fechasolicitudcita"],
                "nivelsocioeconomico" => $data["nivelsocioeconomico"],
                "paisexpidedocumento" => $data["paisexpidedocumento"] ?? null,
                "telefonoresponsable" => $data["telefonoresponsable"] ?? null,
                "telefonosolicitante" => $data["telefonosolicitante"] ?? null,
                "observacionesrecurso" => $data["observacionesrecurso"] ?? null,
                "pacientesolicitacita" => $data["pacientesolicitacita"],
                "citageneralespecifica" => $data["citageneralespecifica"],
                "fechaofrecimientocita" => $data["fechaofrecimientocita"],
                "parentescoresponsable" => $data["parentescoresponsable"] ?? null,
                "parentescosolicitante" => $data["parentescosolicitante"] ?? null,
                "codigoproductoservicio" => $data["codigoproductoservicio"][0],
                "codigoubicacionrecurso" => $data["codigoubicacionrecurso"] ?? null,
                "entidadexpidedocumento" => $data["entidadexpidedocumento"] ?? null,
                "fechasolicitaasignarcita" => $data["fechasolicitaasignarcita"],
                "identificacionresponsable" => $data["identificacionresponsable"] ?? null,
                "primerapellidoresponsable" => $data["primerapellidoresponsable"] ?? null,
                "segundoapellidoresponsable" => $data["segundoapellidoresponsable"] ?? null,
                "conceptofacturacionservicio" => $data["conceptofacturacionservicio"][0],
                "nombresapellidossolicitante" => $data["nombresapellidossolicitante"] ?? null,
                "tipoidentificacionresponsable" => $data["tipoidentificacionresponsable"] ?? null
            ];
            return $this->request("POST", "/api/v1/His/SaveAppointment", $payload, [
                "Authorization" => "Bearer $this->token",
                "Content-Type" => "application/json"
            ]);
        } catch (RequestException $re) {
            Log::error($re->getResponse()->getBody()->getContents());
            throw new Exception(
                json_encode([
                    "message" => "Error al enviar datos a servinte",
                    "error" => $re->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_FAILED_DEPENDENCY
            );
        } catch (ServerException $se) {
            Log::error($se->getResponse()->getBody()->getContents());
            throw new Exception(
                json_encode([
                    "message" => "Error al enviar datos a servinte",
                    "error" => $se->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_FAILED_DEPENDENCY
            );
        }
    }

    public function cancelAppointment(array $data)
    {
        try {

            $payload = [
                "appointmentDocument" => $data["appointmentDocument"],
                "cancellationReason" => $data["cancellationReason"],
                "cancellationPersonName" => $data["cancellationPersonName"],
                "cancellationObservation" => $data["cancellationObservation"],
                "location" => $data["location"],
                "appointment_type" => $data["appointment_type"],
                "userCancel" => $data["userCancel"]
            ];

            return $this->request("POST", "/api/v1/His/CancelAppointment", $payload, [
                "Authorization" => "Bearer $this->token",
                "Content-Type" => "application/json"
            ]);
        } catch (RequestException $re) {

            #Validaciób del limte de citas pendientes por cancelar
            if (PendingCancellation::where('state', 0)->count() > 20) {
             $message = "ALERTA: Se superó el límite de citas pendientes por cancelar en Servinte.";
             Log::alert($message);
            }else{
                $message = "Cancelación realizada en segundo plano debido a un error en Servinte";
            }
            #Registro de la cancelación pendiente
            PendingCancellation::firstOrCreate([
                'appointment_code' => $data["appointmentDocument"],
                'data' => $payload,
            ], [
                'state' => 0
            ]);
            #Respondemos exitosamente para que el flujo continue
            throw new Exception(
                json_encode([
                    "message" => $message,
                    "error" => $re->getResponse()->getBody()->getContents()
                ]),
                Response::HTTP_OK
            );
        }
    }

    public function cancelAppointmentCron(array $data)
    {
        try {
            $payload = [
                "appointmentDocument" => $data["appointmentDocument"],
                "cancellationReason" => $data["cancellationReason"],
                "cancellationPersonName" => $data["cancellationPersonName"],
                "cancellationObservation" => $data["cancellationObservation"],
                "location" => $data["location"],
                "appointment_type" => $data["appointment_type"],
                "userCancel" => $data["userCancel"]
            ];
           
            return $this->request("POST", "/api/v1/His/CancelAppointment", $payload, [
                "Authorization" => "Bearer $this->token",
                "Content-Type" => "application/json"
            ]);
        } catch (RequestException $re) {
            // Guarda o añade el log del error de Servinte en PendingCancellation
            $servinteError = $re->getMessage();
            $pending = PendingCancellation::where('appointment_code', $data['appointmentDocument'])->first();
            if ($pending) {
                $pending->logs_servinte = json_encode($servinteError, JSON_UNESCAPED_UNICODE);
                $pending->updated_at = now();
                $pending->save();
            }
            return null;
        }
    }

    public function history(array $data)
    {
        $payload = [
            "identificacion" => null,
            "idcita" => (string) $data["idcita"]
        ];

        $historyreturn =  $this->request("POST", "/api/v1/His/RetrievePatientAppointmentHistory", $payload, [
            "Authorization" => "Bearer $this->token",
            "Content-Type" => "application/json"
        ]);

        return $historyreturn;
    }
    /**
     * Actualiza los datos de una cita existente.
     * @author Yulisa Jiménez Ramos
     * @param array $data
     * @return array|object
     */
    public function actualizarCita(array $data)
    {

        try {
            return $this->request("POST", "/api/v1/His/UpdateAppointment", $data, [
                "Authorization" => "Bearer $this->token",
                "Content-Type"  => "application/json"
            ]);
        } catch (RequestException $re) {
        }
    }

    public function consultAppointment(array $data)
    {
        $schedule = Schedule::where('appointment_code', $data['idcita'])
            ->first();

        $response = $this->history($data);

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
            //descoomentar cuando ya este la homologacion de 
                /*'codigoproductoservicio' => [ 
                'model' => Procedure::pluck('id', 'code')->toArray(),
                'key' => 'procedure_id'
            ],*/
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
        $response->horacita = isset($response->horacita) ? Carbon::parse($response->horacita)->format('H:i') : $response->horacita;
        $response->duracioncita = isset($response->duracioncita) ? Carbon::parse($response->duracioncita)->format('H:i') : $response->duracioncita;

        /*if (isset($response->duracioncita)) {
            $duracion = Carbon::parse($response->duracioncita)->format('H:i');
            [$h, $m] = explode(':', $duracion);
        
            $horas = $h !== '00' ? ($h === '01' ? '1 hora' : intval($h) . ' horas') : '';
            $minutos = $m !== '00' ? ($m === '01' ? '1 minuto' : intval($m) . ' minutos') : '';
        
            $espacio = ($horas && $minutos) ? ' y ' : '';
            $response->duracioncita = "$duracion " . ($horas . $espacio . $minutos ?: 'sin duración');
        }*/


        return $response;
    }

    /**
     * Obtiene las agendas médicas desde Servinte, envía un request al endpoint /api/v1/His/RetrieveMedicalSchedule
     * con los parámetros de médico, especialidad, fechas y sede, retorna un array con las agendas si existen y 
     * otro si es vacío si no se encontraron agendas o si hubo error 
     * @author Yulisa Jiménez Ramos
     * Fecha de modificación: 15/09/2025
     */
    public function getServinteSchedules(array $data): array
    {
        $payload = [
            "codigoMedico"       => $data['codigoMedico'],
            "codigoEspecialidad" => $data['codigoEspecialidad'] ?? "",
            "fechaInicial"       => $data['fechaInicial'],
            "fechaFinal"         => $data['fechaFinal'],
            "codigoSede"         => $data['codigoSede'] ?? "",
        ];

        $response = $this->request("POST", "/api/v1/His/RetrieveMedicalSchedule", $payload, [
            "Authorization" => "Bearer $this->token",
            "Content-Type"  => "application/json"
        ]);

        if (is_object($response)) {

            if (isset($response->data) && is_array($response->data)) {
                return $response->data;
            }

            if (isset($response->data) && $response->data === [] || $response->data == null) {
                return [];
            }

            if (
                isset($response->status) &&
                isset($response->status->code) &&
                $response->status->code == '404'
            ) {
                Log::info('Servinte sin agendas', [
                    'payload' => $payload,
                    'status'  => $response->status
                ]);
                return [];
            }
        }

        Log::warning('Respuesta inesperada de Servinte', [
            'payload' => $payload,
            'response' => $response
        ]);

        return [];
    }

    /** 
     * Envía solicitud para crear o editar un paciente en Servinte.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/09/05
     * @param array $payload
     */
    public function sendPatient(array $payload): array
    {
        try {
            $response = $this->request("POST", "/api/v1/His/SavePatient", $payload, [
                "Authorization" => "Bearer {$this->token}",
                "Content-Type"  => "application/json"
            ]);

            return json_decode(json_encode($response), true);

        } catch (\Exception $e) {
            Log::error("Error en envío de paciente a Servinte: " . $e->getMessage());
            throw new Exception("No se pudo enviar la información del paciente", 500);
        }
    }


    /**
     * Consulta la historia del paciente para verificar su existencia.
     * Se utiliza antes de la operación de guardar para determinar si es una creación o edición.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/09/08
     */
    public function getPatientupdateid($identificacion)
    {
        try {
            $response = $this->request("POST", "/api/v1/His/RetrievePatientAppointmentHistory", [
                'identificacion' => $identificacion
            ], [
                "Authorization" => "Bearer {$this->token}",
                "Content-Type"  => "application/json"
            ]);

            $response = json_decode(json_encode($response), true);

            if (isset($response) && !empty($response)) {
                return $response;
            }

            return null;
        } catch (\Exception $e) {
            Log::error("Error en getPatientupdateid: " . $e->getMessage());
            return null;
        }
    }
}

