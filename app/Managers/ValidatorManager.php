<?php

namespace App\Managers;

use App\Enums\TimeFrequencies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ValidatorManager
{
    const SERVINTE_RULES = [
        "sede" => 'required|string',
        "sexo" => 'required|string',
        "tipo" => 'required|string',
        "barrio" => 'required|string',
        "idcita" => 'string|nullable',
        "celular" => 'required|string',
        "empresa" => 'required|string',
        "nombre1" => 'required|string',
        "nombre2" => 'string|nullable',
        "urgente" => 'nullable|string',
        "horacita" => 'required|string',
        "telefono" => 'required|string',
        "tipocita" => 'required|string',
        "apellido1" => 'required|string',
        "apellido2" => 'nullable|string',
        "direccion" => 'required|string',
        "fechacita" => 'required|string',
        "localidad" => 'required|string',
        "municipio" => 'required|string',
        "ocupacion" => 'required|string',
        "sedenueva" => 'nullable|string',
        "valorcita" => 'nullable',
        "tipousuario" => 'required|string',
        "codigomedico" => 'required|string',
        "codigopostal" => 'nullable|string',
        "duracioncita" => 'required|string',
        "nacionalidad" => 'required|string',
        "noprogramada" => 'nullable|string', // TODO para las citas extras
        "codigorecurso" => 'nullable|string',
        "indicadorcita" => 'array',
        "observaciones" => 'required|string',
        "identificacion" => 'required|string',
        "paisresidencia" => 'required|string',
        "zonaresidencia" => 'required|string',
        "citaasignadapor" => 'required|string',
        "fechanacimiento" => 'required|string',
        "tiporesponsable" => 'required|string',
        "usuarioregistro" => 'nullable|string',
        "citasolorecursos" => 'nullable|string',
        "tipoprogramacion" => 'required|string',
        "consultoriomedico" => 'required|string',
        "correoelectronico" => 'required|string',
        "nombreresponsable" => 'nullable|string',
        "celularresponsable" => 'nullable|string',
        "codigoespecialidad" => 'required|string',
        "fechasolicitudcita" => 'required|string',
        "nivelsocioeconomico" => 'required|string',
        "paisexpidedocumento" => 'nullable|string',
        "telefonoresponsable" => 'nullable|string',
        "telefonosolicitante" => 'nullable|string',
        "observacionesrecurso" => 'nullable|string',
        "pacientesolicitacita" => 'required|string',
        "citageneralespecifica" => 'required|string',
        "fechaofrecimientocita" => 'required|string',
        "parentescoresponsable" => 'nullable|string',
        "parentescosolicitante" => 'nullable|string',
        "codigoproductoservicio" => 'required|array',
        "codigoubicacionrecurso" => 'nullable|string',
        "entidadexpidedocumento" => 'nullable|string',
        "fechasolicitaasignarcita" => 'required|string',
        "identificacionresponsable" => 'nullable|string',
        "primerapellidoresponsable" => 'nullable|string',
        "segundoapellidoresponsable" => 'nullable|string',
        "conceptofacturacionservicio" => 'required|array',
        "nombresapellidossolicitante" => 'nullable|string',
        "tipoidentificacionresponsable" => 'nullable|string'
    ];

    /**
     * Validación de registro de una cita
     * @param \Illuminate\Http\Request|array $request
     * @return array
     */
    public static function scheduleRegistry($request): array
    {
        $request = is_array($request) ? $request : $request->all();
        $validator = Validator::make($request, [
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
            'add_minutes' => 'string|nullable',
            'reserved_schedules' => 'array',
            'reserved_schedules.*' => 'required|date',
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
            'number_days' => 'required|numeric',
            'mode_id' => 'required|exists:resources,id'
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
            'idcita' => 'required',
            'email' => 'required|email',
            "appointmentDocument" => 'required|string',
            "cancellationReason" => 'required|string',
            "cancellationPersonName" => 'required|string',
            "cancellationObservation" => 'required|string',
            "location" => 'required|string',
            "appointment_type" => 'required|string',
            "userCancel" => 'required|string'
        ], [
            'idcita.required' => 'El código de reserva es requerido.',
            'email.required' => 'El correo electrónico es requerido.',
            'email.email' => 'El correo no es valido.'
        ]);
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function reserve(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date_format:Y-m-d H:i:s',
            'programming_type_id' => 'exists:resources,id',
            'procedure_id' => 'required|array',
            'procedure_id.*' => 'required|numeric|exists:procedures,id',
            'specialty_id' => 'required|exists:speciality_services,id',
            'consulting_room_id' => 'required|exists:consulting_rooms,id',
            'client_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function unreserve(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reserved_schedules' => 'required|array',
            'reserved_schedules.*' => 'required|date',
        ]);

        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    public static function updateStage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "tipo" => 'required|string',
            "identificacion" => 'required|string',
            "nombre1" => 'required|string',
            "apellido1" => 'required|string',
            "sexo" => 'required|string',
            "fechanacimiento" => 'required|string',
            "municipio" => 'required|string',
            "telefono" => 'required|string',
            "empresa" => 'required|string',
            "conceptofacturacionservicio" => 'required',
            "codigoproductoservicio" => 'required',
            "fechacita" => 'required|string',
            "horacita" => 'required|string',
            "duracioncita" => 'required|string',
            "tipoprogramacion" => 'required|string',
            "sede" => 'required|string',
            "idcita" => 'required|string',
        ],[
            'tipo.required' => 'El tipo de identificación es obligatorio',
            'nombre1.required' => 'El primer nombre es obligatorio',
            'apellido1.required' => 'El primer apellido es obligatorio',
            'sexo.required' => 'Debe especificar el sexo del paciente.',
            'fechanacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'conceptofacturacionservicio.required' => 'El concepto de facturación es obligatorio',
            'codigoproductoservicio.required' => 'Se debe seleccionar al menos un examen',
            'tipoprogramacion.required' => ' Se debe seleccionar la jornada de la cita',
        ]);
        
        if ($validator->fails()) {
            return $validator->errors()->all();
        }
        return [];
    }

    /**
     * Retorna las reglas de validación compartidas para creación y edición de pacientes.
     * Se enfoca en campos que son editables por el usuario, como contacto, nacionalidad,
     * ocupación, dirección, y responsable (si aplica). Incluye validaciones condicionales
     * si el país es Colombia y si hay datos de responsable.
     *
     * Esta función se reutiliza en métodos como validatePatientCreation y validatePatientUpdate
     * para evitar duplicidad de reglas.
     *
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param Request $request
     * @return array 
     */
    public static function sharedpatient($request): array
    {
        $rules = [
            "nombre2" => 'nullable|regex:/^[A-Za-zÑñ\s]{1,50}$/',
            "apellido2" => 'nullable|regex:/^[A-Za-zÑñ\s]{1,50}$/',
            "direccion" => 'required|string|min:5',
            "telefono" => 'required|digits:7',
            "celular" => 'required|digits:10',
            "correoelectronico" => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if (strpos($value, 'ñ') !== false || strpos($value, 'Ñ') !== false) {
                        $fail('El correo electrónico no puede contener la letra ñ.');
                    }
                }
            ],
            "nacionalidad" => 'required|string',
            "codigonacionalidad" => 'required|string',
            "ocupacionpaciente" => 'required|string',
            "codigoocupacionpaciente" => 'required|string',
            "paisresidencia" => 'required|string',
            "codigopaisresidencia" => 'required|string',
        ];

        if ($request->get('paisresidencia') === 'Colombia') {
            $rules += [
                "codigodepartamento" => 'required|string',
                "departamento" => 'required|string',
                "codigomunicipio" => 'required|string',
                "municipio" => 'required|string',
                "codigolocalidadresidencia" => 'required|string',
                "localidadresidencia" => 'required|string',
                "codigobarrioresidencia" => 'required|string',
                "barrioresidencia" => 'required|string',
            ];
        }

        if ($request->filled('tiporesponsable')) {
            $rules += [
                "tiporesponsable" => 'required|string',
                "identificacionresponsable" => 'required|string',
                "nombreresponsable" => 'required|string',
                "apellido1responsable" => 'required|string',
                "apellido2responsable" => 'nullable|string',
                "codigoparentescoresponsable" => 'required|string',
                "parentescoresponsable" => 'required|string',
                "telefonoresponsable" => 'required|digits:10',
                "celularresponsable" => 'required|digits:7',
            ];
        }

        return $rules;
    }

    /**
     * Valida los datos requeridos para la creación de un paciente.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param Request $request
     * @return array
     */
    public static function validatePatientCreation($request): array
    {
        $tipoDocumento = $request->get('tipo');
        $isRegistraduria = in_array($tipoDocumento, ['CEDULA DE CIUDADANIA', 'TARJETA DE IDENTIDAD', 'REGISTRO CIVIL DE NACIMIENTO', 
        'MENOR SIN IDENTIFICACION', 'ADULTO SIN IDENTIFICACION 11', 'NIT', 'SALVO CONDUCTO DE PERTENENCIA', 'CERTIFICADO DE NACIDO VIVO']);
        $documentRule = $isRegistraduria ? 'required|digits:10' : 'required|alpha_num|min:5|max:20';

        $creationRules = [
            "tipo" => 'required|string',
            "identificacion" => $documentRule,
            "nombre1" => 'required|regex:/^[A-Za-zÑñ\s]{1,50}$/',
            "apellido1" => 'required|regex:/^[A-Za-zÑñ\s]{1,50}$/',
            "sexo" => 'required|in:M,F,I',
            "fechanacimiento" => 'required|date|before:today',
        ];

        $rules = array_merge($creationRules, self::sharedPatient($request));
        $validator = Validator::make($request->all(), $rules);

        return $validator->fails() ? $validator->errors()->all() : [];
    }
    
    /**
     * Valida los datos permitidos para la edición de un paciente.
     * @author Yulisa Jiménez
     * Fecha creación: 2025/07/09
     * @param Request $request
     * @return array
     */
    public static function validatePatientUpdate($request): array
    {
        $rules = self::sharedPatient($request);
        $validator = Validator::make($request->all(), $rules);

        return $validator->fails() ? $validator->errors()->all() : [];
    }
}
