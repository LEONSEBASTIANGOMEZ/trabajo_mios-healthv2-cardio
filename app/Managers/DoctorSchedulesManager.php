<?php

namespace App\Managers;

use App\Models\DoctorSchedule;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use App\Models\TypeProgramming;
use App\Utils\Helpers;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DoctorSchedulesManager
{
    public static function getAvailableAgendas(DoctorSchedule $doctorSchedule, int $type_programming_id, $procedures): array
    {
        if (Carbon::parse($doctorSchedule->date)->isBefore(Carbon::today())) {
            throw new Exception('La fecha del horario del doctor es: '. $doctorSchedule->date .', esta no puede ser anterior a la fecha actual: '.  Carbon::today()->toDateString(), Response::HTTP_BAD_REQUEST);
        }

        if (!$doctorSchedule) {
            throw new Exception('Horario del doctor no encontrado', Response::HTTP_NOT_FOUND);
        }

        $typeProgramming = TypeProgramming::find($type_programming_id);
        if (!$typeProgramming) {
            throw new Exception('Tipo de programación no encontrado', Response::HTTP_NOT_FOUND);
        }

        $hourStart = $doctorSchedule->data['start'] ?? null;
        $hourEnd = $doctorSchedule->data['end'] ?? null;
        $date = $doctorSchedule->date;

        if (!$hourStart || !$hourEnd) {
            throw new Exception('Datos de inicio o fin del horario no encontrados', Response::HTTP_BAD_REQUEST);
        }

        // Convertir horas a minutos
        $proceduresToCount = gettype($procedures) === 'string' ? json_decode($procedures) : $procedures;
        $proceduresToCount = count($proceduresToCount);
        $durationInMinutes = Helpers::timeToMinutes($typeProgramming->duration);
        $durationInMinutes  = $durationInMinutes * $proceduresToCount;
        $startMinutes = Helpers::timeToMinutes($hourStart);
        $endMinutes = Helpers::timeToMinutes($hourEnd);

        if ($startMinutes >= $endMinutes) {
            throw new Exception('El horario de inicio es mayor o igual al de fin', Response::HTTP_BAD_REQUEST);
        }

        // Obtener horarios ocupados
        $occupiedSchedules = Schedule::where('doctor_id', $doctorSchedule->doctor_id);
        // *****************************************************************
        // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
        if (isset($doctorSchedule->speciality_service->speciality_id)) {
            $occupiedSchedules = $occupiedSchedules->where('speciality_id', $doctorSchedule->speciality_service->speciality_id);
        }
        // *****************************************************************
        $occupiedSchedules = $occupiedSchedules->where('consulting_room_id', $doctorSchedule->consulting_room_id)
        ->whereIn('state', [12, 13]) // Estados ocupados
        ->whereDate('start', $date)
        ->orderBy('start')
        ->get(['start', 'end', 'speciality_id', 'procedure_id'])
        ->filter(function ($schedule) use ($doctorSchedule) {
            if (isset($doctorSchedule->speciality_service->speciality_id)) return true;
            $acceptedProcedures = $doctorSchedule->acceptedProcedures()
            ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
            ->pluck("doctor_procedures.procedure_id")->toArray();
            if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
            return false;
        });

        // Obtener horarios reservados
        $reservedSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id);
        // *****************************************************************
        // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
        if (isset($doctorSchedule->speciality_service->speciality_id)) {
            $reservedSchedules = $reservedSchedules->where('speciality_id', $doctorSchedule->speciality_service->speciality_id);
        }
        // *****************************************************************
        $reservedSchedules = $reservedSchedules->where('consulting_room_id', $doctorSchedule->consulting_room_id)
        ->whereIn('state', [11, 12])
        ->whereDate('start', '=', $date)
        ->orderBy('start')
        ->get(['start', 'end', 'speciality_id', 'procedure_id'])
        ->filter(function ($schedule) use ($doctorSchedule) {
            if (isset($doctorSchedule->speciality_service->speciality_id)) return true;
            $acceptedProcedures = $doctorSchedule->acceptedProcedures()
            ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
            ->pluck("doctor_procedures.procedure_id")->toArray();
            if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
            return false;
        });

        $allSchedules = $occupiedSchedules->concat($reservedSchedules);

        // Convertir los horarios ocupados y reservados a intervalos en minutos
        $occupiedIntervals = collect($allSchedules->map(function ($schedule) {
            return [
                'start' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->start))),
                'end' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->end))),
            ];
        }));

        $currentTime = $startMinutes;

        $availableIntervalsData = [
            'schedule_date_time' => "$date",
            'type_programming_code' => $typeProgramming->code,
            'type_programming_duration' => Helpers::multiplyDuration($typeProgramming->duration, $proceduresToCount)
        ];

        $initTime = [$currentTime, $durationInMinutes, $endMinutes];

        return self::getAvailableIntervals($initTime, $occupiedIntervals, $availableIntervalsData);
    }

    private static function getAvailableIntervals(array $initTime, Collection $occupiedIntervals, array $availableIntervalsData): array
    {
        $availableIntervals = [];
        [$currentTime, $durationInMinutes, $endMinutes] = $initTime;
        while ($currentTime + $durationInMinutes <= $endMinutes) {
            // Verifica si el intervalo actual está ocupado
            $isOccupied = $occupiedIntervals->contains(function ($interval) use ($currentTime, $durationInMinutes) {
                return $currentTime < $interval['end'] && ($currentTime + $durationInMinutes) > $interval['start'];
            });

            if (!$isOccupied) {
                // Agrega intervalo disponible
                $availableIntervals[] = [
                    'schedule_time' => Helpers::minutesToTime($currentTime)." - ".Helpers::minutesToTime($currentTime + $durationInMinutes),
                    'schedule_date_time' => "{$availableIntervalsData["schedule_date_time"]} ".Helpers::minutesToTime($currentTime),
                    'start' => date('H:i', strtotime(Helpers::minutesToTime($currentTime))),
                    'type_programming_code' => $availableIntervalsData["type_programming_code"],
                    'type_programming_duration' => $availableIntervalsData["type_programming_duration"]
                ];
                $currentTime += $durationInMinutes;
            }  else {
                $occupiedIntervalEnd = $occupiedIntervals->filter(function ($interval) use ($currentTime, $durationInMinutes) {
                    return $currentTime < $interval['end'] && ($currentTime + $durationInMinutes) > $interval['start'];
                })->first()['end'];

                $currentTime = $occupiedIntervalEnd;
            }
        }
        return $availableIntervals;
    }
}
