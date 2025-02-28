<?php

namespace App\Managers;

use App\Enums\ScheduleStates;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\History;
use App\Models\Parameter;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TemporalSchedule;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TemporalScheduleManager
{
    /**
     * Buscando estado, de tal manera que se compranda mejor el código y las acciones realizadas
     */
    public static function statusRequired($state, $filter = 'name')
    {
        //Lista de estados (confirmando que estado se esta utilizando)
        $state_list =  Parameter::parameterTypeFilter([2,3])->get();
        $state_selected  = current($state_list->where($filter,$state)->toArray());

        return $state_selected;
    }

    private static function checkAvailability(array $data)
    {
        $schedulingGeneratorManager = new SchedulingGeneratorManager($data);

        if(!$schedulingGeneratorManager->validateReservation()){
            return [
                "message" => 'La agenda fue ocupada en el tiempo de selección.',
                "status_code" => 400
            ];
        }

        if($schedulingGeneratorManager->validateSchedule()){
            return [
                "message" => 'Ya tiene una cita asignada con el mismo doctor y mismo horario.',
                "status_code" => 400
            ];
        }
    }

    public static function saveSchedule(
        Procedure $procedure,
        array $request,
        $rrhh_id,
        $appointment_code,
        $temporalSchedules
    )
    {
        $specialty = $procedure->procedure_speciality_services()
        ->where("speciality_services.id", $request["specialty_id"])
        ->first();
        $campaign_id = $specialty->campaign_id;
        $end_date = TemporalSchedule::calculateEndDate($request["start_date"], $request["programming_type_id"]);

        /** Registra la cita */
        $Schedule = new Schedule();
        $Schedule->doctor_id = $request["doctor_id"];
        $Schedule->appointment_code = $appointment_code;
        $Schedule->start = $request["start_date"];
        $Schedule->end = $end_date;
        $Schedule->state = ScheduleStates::CONFIRMED_STATE;
        $Schedule->campaign_id = $campaign_id;
        $Schedule->client_id = $request["client_id"];
        $Schedule->procedure_id = $procedure->id;
        $Schedule->speciality_id = $request["specialty_id"];
        $Schedule->consulting_room_id = $request["consulting_room_id"];
        $Schedule->entity = $request["entity"] ?? "";
        $Schedule->date_client = null;
        $Schedule->first_date = null;
        $Schedule->mode_id = $request["mode_id"] ?? null;
        $Schedule->meeting_type_id = $request["meeting_type_id"] ?? null;
        $Schedule->procedure_type_id = $procedure->procedure_type ?? null;
        $Schedule->programming_type_id = $request["programming_type_id"] ?? null;
        $Schedule->meeting_sub_type_id = $request["meeting_sub_type_id"] ?? null;
        $Schedule->observations = $request["observations"] ?? null;
        $Schedule->other_information = $request["other_information"] ?? null;
        $Schedule->rrhh_id = $rrhh_id;
        $Schedule->fechasolicitaasignarcita = $request['fechasolicitaasignarcita'];
        $Schedule->fechaofrecimientocita = $request['fechaofrecimientocita'];
        $Schedule->fechasolicitudcita = $request['fechasolicitudcita'];
        $Schedule->is_extra_schedule = $request['noprogramada'] ?? false;
        $Schedule->save();

        $temporalSchedule = $temporalSchedules->filter(function ($temporalSchedule) use ($procedure, $request) {
            if (
                $temporalSchedule->procedure_id == $procedure->id
                && $temporalSchedule->start == "{$request["start_date"]}:00"
            ) {
                return True;
            }
            return False;
        })->first();

        /**Registra en la tabla temporal */
        $temporalSchedule->doctor_id = $request["doctor_id"];
        $temporalSchedule->start = $request["start_date"];
        $temporalSchedule->end = $end_date;
        $temporalSchedule->state = ScheduleStates::CONFIRMED_STATE;
        $temporalSchedule->procedure_id = $procedure->id;
        $temporalSchedule->speciality_id = $request["specialty_id"];
        $temporalSchedule->consulting_room_id = $request["consulting_room_id"];
        $temporalSchedule->client_id = $request["client_id"];
        $temporalSchedule->campaign_id = $campaign_id;
        $temporalSchedule->rrhh_id = $rrhh_id;
        $temporalSchedule->schedule_id = $Schedule->id;
        $temporalSchedule->is_extra_schedule = $request["noprogramada"] ?? false;
        $temporalSchedule->save();

        /**Crea un historico de la cita guardada */
        $History = History::create([
            'procedure_id'      => $procedure->id,
            'doctor_id'         => $request["doctor_id"],
            'data'              => $Schedule,
            'tipification_id'   => $request["motivo"] ?? 3,
            'observation'       => $request["observations"],
            'user_id'           => $rrhh_id,
            'state_id'          => ScheduleStates::CONFIRMED_STATE
        ]);
    }

    /**
     * Undocumented function
     *
     * @param array $request
     * @param int|string $appointmentDocument
     * @return void
     */
    public static function agendaRegistration(array $request, $appointment_code): array
    {
        DB::beginTransaction();
        try {
            $error = self::checkAvailability($request);
            if (!empty($error)) {
                return $error;
            }
            date_default_timezone_set("America/Bogota");
            $appointments = self::byProcedure($request, $appointment_code);
            $mode = Resource::find($request["mode_id"]);
            $consultingRoom = ConsultingRoom::find($request["consulting_room_id"]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Ocurrió un error al intentar crear el recurso. Detalle: ' . $e);
            return [
                "message" => "Ocurrio un error al intentar crear el recurso. ",
                "error" => $e,
                "status_code" => 500
            ];
        }
        DB::commit();
        return [
            "message" => 'La agenda se registro correctamente.',
            "status_code" => Response::HTTP_CREATED,
            "data" => [
                'client' => "{$request['first_name']} {$request['last_name']}",
                'consultingRoom' => $consultingRoom->name,
                'appointments' => $appointments,
                'mode' => $mode->code
                // 'path_preparation' => $Procedures2->pluck("path_preparation")->toArray(),
                // 'path_file_name' => $Procedures2->pluck("path_file_name")->toArray(),
            ]
        ];
    }

    private static function getRrhhAndScheduledStatus(): array
    {
        $rrhh_id = session('rrhh_id') ?? 1;
        $it_is_scheduled = self::statusRequired('Confirmado');
        return [$rrhh_id, $it_is_scheduled];
    }

    private static function getDoctorAndSpecialty(array $request)
    {
        $doctor = Doctor::find($request["doctor_id"]);
        $specialty = SpecialityService::find($request["specialty_id"]);

        return [$doctor, $specialty];
    }

    /**
     *
     *
     * @param array $request
     * @param mixed $appointment_code
     * @return \Illuminate\Database\Eloquent\Collection|\Illuminate\Support\Collection
     */
    private static function byProcedure(array $request, $appointment_code)
    {
        [$rrhh_id, $_] = self::getRrhhAndScheduledStatus();
        [$doctor, $specialty] = self::getDoctorAndSpecialty($request);
        $dateTime = Carbon::parse($request["start_date"]);
        $temporalSchedules = TemporalSchedule::whereIn('id', array_keys($request["reserved_schedules"]))
        ->get();
        return Procedure::whereIn('id', $request["procedure_id"])
        ->get()->each(function($procedure) use (
            $rrhh_id,
            $request,
            $appointment_code,
            $temporalSchedules
        ) {
            self::saveSchedule(
                $procedure,
                $request,
                $rrhh_id,
                $appointment_code,
                $temporalSchedules
            );
        })->map(function ($procedure) use ($appointment_code, $specialty, $doctor, $dateTime) {
            return [
                "appointmentCode" => $appointment_code,
                "date" => $dateTime->format('Y-m-d'),
                "hour" => $dateTime->format('H:i'),
                "specialty" => $specialty->name,
                "procedure" => $procedure->name,
                "doctor" => $doctor->full_name,
            ];
        });
    }
}
