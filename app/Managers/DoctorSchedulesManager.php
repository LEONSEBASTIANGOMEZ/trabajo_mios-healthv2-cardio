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
use Illuminate\Support\Facades\DB;

class DoctorSchedulesManager
{
    /**
     * Estado de agenda sin programar
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     */
    const NO_SCHEDULING_STATE = 11;

    /**
     * Estado de agenda programada
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     */
    const SCHEDULED_STATE = 12;

    /**
     * Estado de agenda confirmada
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     */
    const CONFIRMED_STATE = 13;

    /**
     * Retorna las agendas disponibles
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $doctorSchedules
     * @param integer $type_programming_id
     * @param string|object|array $procedures
     * @return Collection
     */
    public static function getAvailableAgendas(Collection $doctorSchedules, int $type_programming_id, $procedures): Collection
    {
        $doctorSchedules = self::mapDoctorSchedules($doctorSchedules);

        $doctorSchedules->each(function ($doctorSchedule) {
            self::validateDoctorSchedule($doctorSchedule);
        });

        $typeProgramming = TypeProgramming::find($type_programming_id);
        if (!$typeProgramming) {
            throw new Exception('Tipo de programación no encontrado', Response::HTTP_NOT_FOUND);
        }

        $procedures = gettype($procedures) === 'string' ? json_decode($procedures) : $procedures;
        $procedures = count($procedures);

        $doctorSchedules->map(function ($doctorSchedule) use ($typeProgramming, $procedures) {
            $initTime = self::getInitTime($doctorSchedule, $typeProgramming, $procedures);
            $doctorSchedule->initTime = $initTime;
            return $doctorSchedule;
        });

        // Obtener horarios ocupados
        $occupiedSchedules = self::getOccupiedSchedules($doctorSchedules);

        // Obtener horarios reservados
        $reservedSchedules = self::getReservedSchedules($doctorSchedules);


        $allSchedules = $occupiedSchedules->map(function ($item, $key) use ($reservedSchedules) {
            return $reservedSchedules[$key] ? array_merge($item, $reservedSchedules[$key]) : $item;
        });

        // Convertir los horarios ocupados y reservados a intervalos en minutos
        $occupiedIntervals = collect($allSchedules->map(function ($schedules) {
            return array_map(function ($schedule) {
                return [
                    'start' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->start))),
                    'end' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->end))),
                ];
            }, $schedules);
        }));

        return $doctorSchedules->mapWithKeys(function ($doctorSchedule) use (
            $typeProgramming,
            $procedures,
            $occupiedIntervals
        ) {
            $availableIntervalsData = [
                'schedule_date_time' => "$doctorSchedule->date",
                'type_programming_code' => $typeProgramming->code,
                'type_programming_duration' => Helpers::multiplyDuration($typeProgramming->duration, $procedures)
            ];
            return [
                $doctorSchedule->doctor_id => self::getAvailableIntervals(
                    $doctorSchedule->initTime,
                    collect($occupiedIntervals[$doctorSchedule->doctor_id]),
                    $availableIntervalsData
                )
            ];
        });
    }

    /**
     * Retorna los intervalos disponibles para programar una cita
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param array $initTime
     * @param Collection $occupiedIntervals
     * @param array $availableIntervalsData
     * @return array
     */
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

    /**
     * Retorna los horarios reservados de los doctores
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $doctorSchedules
     * @return Collection
     */
    private static function getReservedSchedules(Collection $doctorSchedules): Collection
    {
        $reservedSchedules = TemporalSchedule::whereIn('temporal_schedules.state', [self::NO_SCHEDULING_STATE, self::SCHEDULED_STATE]);
        $reservedSchedules = $reservedSchedules->where(function ($query) use ($doctorSchedules) {
            foreach ($doctorSchedules as $doctorSchedule) {
                $query = $query->orWhere(function ($query) use ($doctorSchedule) {
                    $query->where('temporal_schedules.consulting_room_id', $doctorSchedule->consulting_room_id)
                    ->whereDate('temporal_schedules.start', '=', $doctorSchedule->date)
                    ->where('temporal_schedules.doctor_id', $doctorSchedule->doctor_id);
                    // *****************************************************************
                    // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
                    if (isset($doctorSchedule->speciality_service->speciality_id)) {
                        $query = $query->where('temporal_schedules.speciality_id', $doctorSchedule->speciality_service->speciality_id);
                    }
                    // *****************************************************************
                    return $query;
                });
            }
            return $query;
        });
        return $reservedSchedules->select(
            "temporal_schedules.doctor_id",
            DB::raw("JSON_ARRAYAGG(
                JSON_OBJECT(
                    'start', temporal_schedules.start,
                    'end', temporal_schedules.end,
                    'speciality_id', temporal_schedules.speciality_id,
                    'procedure_id', temporal_schedules.procedure_id
                )
            ) as data")
        )->groupBy("temporal_schedules.doctor_id")->pluck("data", "doctor_id")
        ->map(function ($schedules, $doctor_id) use ($doctorSchedules) {
            if (isset($doctorSchedules[$doctor_id]->speciality_service->speciality_id)) return true;
            $schedules = json_decode($schedules);
            return array_filter($schedules, function ($schedule) use ($doctorSchedules, $doctor_id) {
                $acceptedProcedures = $doctorSchedules[$doctor_id]->acceptedProcedures()
                ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
                ->pluck("doctor_procedures.procedure_id")->toArray();
                if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
                return false;
            });
        });
    }

    /**
     * Retorna los horarios ocupados de los doctores
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $doctorSchedules
     * @return Collection
     */
    private static function getOccupiedSchedules(Collection $doctorSchedules): Collection
    {
        $occupiedSchedules = Schedule::whereIn('schedules.state', [self::SCHEDULED_STATE, self::CONFIRMED_STATE]);
        $occupiedSchedules = $occupiedSchedules->where(function ($query) use ($doctorSchedules) {
            foreach ($doctorSchedules as $doctorSchedule) {
                $query = $query->orWhere(function ($query) use ($doctorSchedule) {
                    $query->where('schedules.consulting_room_id', $doctorSchedule->consulting_room_id)
                    ->where('schedules.doctor_id', $doctorSchedule->doctor_id)
                    ->whereDate('schedules.start', $doctorSchedule->date);
                    // *****************************************************************
                    // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
                    if (isset($doctorSchedule->speciality_service->speciality_id)) {
                        $query = $query->where('schedules.speciality_id', $doctorSchedule->speciality_service->speciality_id);
                    }
                    // *****************************************************************
                    return $query;
                });
            }
            return $query;
        });
        return $occupiedSchedules->select(
            "schedules.doctor_id",
            DB::raw("JSON_ARRAYAGG(
                JSON_OBJECT(
                    'start', schedules.start,
                    'end', schedules.end,
                    'speciality_id', schedules.speciality_id,
                    'procedure_id', schedules.procedure_id
                )
            ) as data")
        )->groupBy("schedules.doctor_id")->pluck("data", "doctor_id")
        ->map(function ($schedules, $doctor_id) use ($doctorSchedules) {
            if (isset($doctorSchedules[$doctor_id]->speciality_service->speciality_id)) return true;
            $schedules = json_decode($schedules);
            return array_filter($schedules, function ($schedule) use ($doctorSchedules, $doctor_id) {
                $acceptedProcedures = $doctorSchedules[$doctor_id]->acceptedProcedures()
                ->where('doctor_procedures.speciality_id', $schedule->speciality_id)
                ->pluck("doctor_procedures.procedure_id")->toArray();
                if (in_array($schedule->procedure_id, $acceptedProcedures)) return true;
                return false;
            });
        });
    }

    /**
     * Valida si el horario del doctor es correcto
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param DoctorSchedule $doctorSchedule
     * @throws Exception
     */
    private static function validateDoctorSchedule(DoctorSchedule $doctorSchedule)
    {
        if (Carbon::parse($doctorSchedule->date)->isBefore(Carbon::today())) {
            throw new Exception('La fecha del horario del doctor es: '. $doctorSchedule->date .', esta no puede ser anterior a la fecha actual: '.  Carbon::today()->toDateString(), Response::HTTP_BAD_REQUEST);
        }

        if (!$doctorSchedule) {
            throw new Exception('Horario del doctor no encontrado', Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Retorna el tiempo de inicio de la programación de la cita
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param DoctorSchedule $doctorSchedule
     * @param TypeProgramming $typeProgramming
     * @param int $procedures
     * @return void
     */
    private static function getInitTime(DoctorSchedule $doctorSchedule, TypeProgramming $typeProgramming, int $procedures)
    {
        $hourStart = $doctorSchedule->data['start'] ?? null;
        $hourEnd = $doctorSchedule->data['end'] ?? null;

        if (!$hourStart || !$hourEnd) {
            throw new Exception('Datos de inicio o fin del horario no encontrados', Response::HTTP_BAD_REQUEST);
        }

        // Convertir horas a minutos
        $durationInMinutes = Helpers::timeToMinutes($typeProgramming->duration);
        $durationInMinutes  = $durationInMinutes * $procedures;
        $startMinutes = Helpers::timeToMinutes($hourStart);
        $endMinutes = Helpers::timeToMinutes($hourEnd);

        if ($startMinutes >= $endMinutes) {
            throw new Exception('El horario de inicio es mayor o igual al de fin', Response::HTTP_BAD_REQUEST);
        }

        return [$startMinutes, $durationInMinutes, $endMinutes];
    }

    /**
     * Mapea la programación del doctor con el id del mismo
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $doctorSchedules
     * @return Collection
     */
    private static function mapDoctorSchedules(Collection $doctorSchedules): Collection
    {
        return $doctorSchedules->mapWithKeys(function ($doctorSchedule) {
            return [$doctorSchedule->doctor_id => $doctorSchedule];
        });
    }
}
