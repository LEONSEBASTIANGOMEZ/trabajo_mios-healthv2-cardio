<?php

namespace App\Managers;

use App\Enums\ScheduleStates;
use App\Models\DoctorProcedure;
use App\Models\DoctorSchedule;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use App\Models\TypeProgramming;
use App\Models\PendingSchedule;
use App\Models\HistoryCancelSchedule;
use App\Utils\Helpers;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;


class DoctorSchedulesManager
{
    /**
     * Agendas ocupadas de los doctores
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var Collection
     */
    private static $occupiedIntervals;

    /**
     * Horarios de los doctores
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var Collection
     */
    private static $doctorSchedules;

    /**
     * Tipo de programación de la cita
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var TypeProgramming
     */
    private static $typeProgramming;

    /**
     * Procedimientos a programar en la cita
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var mixed
     */
    private static $procedures;

    private static $addMinutes;

    /**
     * Establece el valor de la variable doctorSchedules
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection|null $doctorSchedules
     * @return self
     */
    public static function setDoctorSchedules(Collection $doctorSchedules): self
    {
        self::$doctorSchedules = $doctorSchedules ?? self::$doctorSchedules;
        return new self();
    }

    /**
     * Retorna el valor de la variable doctorSchedules
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return Collection
     */
    public static function getDoctorSchedule(): Collection
    {
        return self::$doctorSchedules;
    }

    /**
     * Busca las agendas ocupadas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $doctorSchedules
     * @param integer $type_programming_id
     * @param string|object|array $procedures
     * @return self
     */
    public static function searchOccupiedAgendas(Collection $doctorSchedules, int $type_programming_id): self
    {
        self::$typeProgramming = TypeProgramming::find($type_programming_id);
        if (!self::$typeProgramming) {
            throw new Exception('Tipo de programación no encontrado', Response::HTTP_NOT_FOUND);
        }
        $beforeDoctorSchedule = null;
        $newDoctorSchedule =  collect([]);
        foreach ($doctorSchedules->toArray() as $doctorSchedule) {
            if (is_null($beforeDoctorSchedule)) {
                $beforeDoctorSchedule = $doctorSchedule;
                continue;
            }
            $equalDoctorId = $doctorSchedule["doctor_id"] == $beforeDoctorSchedule["doctor_id"];
            $equalConsultingRoomId = $doctorSchedule["consulting_room_id"] == $beforeDoctorSchedule["consulting_room_id"];
            $equalDate = $doctorSchedule["date"] == $beforeDoctorSchedule["date"];
            $equalDay = $doctorSchedule["data"]['day'] == $beforeDoctorSchedule["data"]['day'];
            $isNextTo = $doctorSchedule["data"]['start'] == $beforeDoctorSchedule["data"]['end'];
            if ($equalDoctorId && $equalConsultingRoomId && $equalDate && $equalDay && $isNextTo) {
                $beforeDoctorSchedule["data"]['end'] = $doctorSchedule["data"]['end'];
                [$currentTime, $durationInMinutes, $endMinutes] = self::getInitTime($beforeDoctorSchedule, self::$typeProgramming, self::$procedures);
                if (($currentTime + $durationInMinutes) > $endMinutes) {
                    continue;
                }
                $newDoctorSchedule->push($beforeDoctorSchedule);
               // $beforeDoctorSchedule = null;
                continue;
            }
            $beforeDoctorSchedule = $doctorSchedule;
        }
        
        $doctorSchedules = $newDoctorSchedule->isEmpty() ? collect($doctorSchedules->toArray()) : $newDoctorSchedule;
        self::$doctorSchedules = self::mapDoctorSchedules($doctorSchedules);
        self::$doctorSchedules = self::$doctorSchedules->map(function ($doctorSchedule) {
            $initTime = self::getInitTime($doctorSchedule, self::$typeProgramming, self::$procedures);
            $doctorSchedule["initTime"] = $initTime;
            return $doctorSchedule;
        }); 

        self::$doctorSchedules->each(function ($doctorSchedule) {
            self::validateDoctorSchedule($doctorSchedule);
        });
        
        // Obtener horarios ocupados
        $occupiedSchedules = self::getOccupiedSchedules(self::$doctorSchedules);
        // Obtener horarios reservados
        $reservedSchedules = self::getReservedSchedules(self::$doctorSchedules);

        if (!$occupiedSchedules->count()) {
            $allSchedules = $reservedSchedules;
        } else if (!$reservedSchedules->count()) {
            $allSchedules = $occupiedSchedules;
        } else {
            $allSchedules = $reservedSchedules->merge($occupiedSchedules->toArray());
        }
        // Convertir los horarios ocupados y reservados a intervalos en minutos
        self::$occupiedIntervals = collect($allSchedules->map(function ($schedules) {
            return array_map(function ($schedule) {
                return [
                    'start' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->start))),
                    'end' => Helpers::timeToMinutes(date('H:i', strtotime($schedule->end))),
                ];
            }, $schedules);
        }));

        return new self();
    }

    /**
     * Retorna las fechas disponibles para programar una cita
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return Collection
     */
    public function getAvailableDates(): Collection
    {
        return self::$doctorSchedules->filter(function ($doctorSchedule) {
            $availableIntervalsData = [
                'schedule_date_time' => "$doctorSchedule->date",
                'type_programming_code' => self::$typeProgramming->code,
                'type_programming_duration' => Helpers::multiplyDuration(self::$typeProgramming->duration, self::$procedures)
            ];

            $key = "$doctorSchedule->doctor_id$doctorSchedule->consulting_room_id$doctorSchedule->date{$doctorSchedule->data["day"]}{$doctorSchedule->data["start"]}";
            $intervals = self::getAvailableIntervals(
                $doctorSchedule->initTime,
                collect(self::$occupiedIntervals[$key] ?? []),
                $availableIntervalsData
            );
            if (count($intervals)) {
                return true;
            }
            return false;
        })->values();
    }

    /**
     * Retorna los intervalos disponibles para programar una cita en una fecha específica
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return Collection
     */
    public function getAvailableAgendas(): Collection
    {  
        return self::$doctorSchedules->mapWithKeys(function ($doctorSchedule) {
            $availableIntervalsData = [
                'schedule_date_time' => "{$doctorSchedule["date"]}",
                'type_programming_code' => self::$typeProgramming->code,
                'type_programming_duration' => Helpers::multiplyDuration(self::$typeProgramming->duration, self::$procedures)
            ];
            $key = "{$doctorSchedule["doctor_id"]}{$doctorSchedule["consulting_room_id"]}{$doctorSchedule["date"]}{$doctorSchedule["data"]['day']}{$doctorSchedule["data"]['start']}";
            return [
                $key => self::getAvailableIntervals(
                    $doctorSchedule["initTime"],
                    collect(self::$occupiedIntervals[$key] ?? []),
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
                    'schedule_time' => Helpers::minutesToTime($currentTime) . " - " . Helpers::minutesToTime($currentTime + $durationInMinutes),
                    'schedule_date_time' => "{$availableIntervalsData["schedule_date_time"]} " . Helpers::minutesToTime($currentTime),
                    'start' => date('H:i', strtotime(Helpers::minutesToTime($currentTime))),
                    'type_programming_code' => $availableIntervalsData["type_programming_code"],
                    'type_programming_duration' => $availableIntervalsData["type_programming_duration"]
                ];
                $currentTime += $durationInMinutes;
            } else {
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
        $reservedSchedules = TemporalSchedule::whereIn('temporal_schedules.state', [ScheduleStates::SCHEDULED_STATE, ScheduleStates::CONFIRMED_STATE])
            ->where(function ($query) use ($doctorSchedules) {
                foreach ($doctorSchedules as $doctorSchedule) {
                    $query = $query->orWhere(function ($query) use ($doctorSchedule) {
                        $query->where('temporal_schedules.consulting_room_id', $doctorSchedule["consulting_room_id"])
                            ->whereDate('temporal_schedules.start', '=', $doctorSchedule["date"])
                            ->where('temporal_schedules.doctor_id', $doctorSchedule["doctor_id"]);
                        // *****************************************************************
                        // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
                        if (isset($doctorSchedule["speciality_service"]["speciality_id"])) {
                            $query = $query->where('temporal_schedules.speciality_id', $doctorSchedule["speciality_service"]["speciality_id"]);
                        }
                        // *****************************************************************
                        return $query;
                    });
                }
                return $query;
            });
        return $reservedSchedules->select(
            DB::raw("CONCAT(
                temporal_schedules.doctor_id, 
                temporal_schedules.consulting_room_id, 
                DATE_FORMAT(temporal_schedules.start, '%Y-%m-%d'),
                WEEKDAY(temporal_schedules.start) + 1,
                DATE_FORMAT(temporal_schedules.start, '%H:%i:%s')
            ) AS key_id"),
            DB::raw("JSON_ARRAYAGG(
                JSON_OBJECT(
                    'start', temporal_schedules.start,
                    'end', temporal_schedules.end,
                    'speciality_id', temporal_schedules.speciality_id,
                    'procedure_id', temporal_schedules.procedure_id
                )
            ) as data")
        )->groupBy("key_id")->pluck("data", "key_id")
            ->map(function ($schedules, $key_id) use ($doctorSchedules) {
                if (isset($doctorSchedules[$key_id]->speciality_service->speciality_id)) return true;
                $schedules = json_decode($schedules);
                return array_filter($schedules, function ($schedule) use ($doctorSchedules, $key_id) {
                    if (!isset($doctorSchedules[$key_id])) return false;
                    $acceptedProcedures = collect($doctorSchedules[$key_id]["accepted_procedures"])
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
        $occupiedSchedules = Schedule::whereIn('schedules.state', [ScheduleStates::SCHEDULED_STATE, ScheduleStates::CONFIRMED_STATE]);
        $occupiedSchedules = $occupiedSchedules->where(function ($query) use ($doctorSchedules) {
            foreach ($doctorSchedules as $doctorSchedule) {
                $query = $query->orWhere(function ($query) use ($doctorSchedule) {
                    $query->where('schedules.consulting_room_id', $doctorSchedule["consulting_room_id"])
                        ->where('schedules.doctor_id', $doctorSchedule["doctor_id"])
                        ->whereDate('schedules.start', $doctorSchedule["date"]);
                    // *****************************************************************
                    // ? Esto "doctorSchedule->speciality_service" consulta el modelo de procedimientos por doctor
                    if (isset($doctorSchedule["speciality_service"]["speciality_id"])) {
                        $query = $query->where('schedules.speciality_id', $doctorSchedule["speciality_service"]["speciality_id"]);
                    }
                    // *****************************************************************
                    return $query;
                });
            }
            return $query;
        });
        return $occupiedSchedules->select(
            DB::raw("CONCAT(
                schedules.doctor_id, 
                schedules.consulting_room_id, 
                DATE_FORMAT(schedules.start, '%Y-%m-%d'),
                WEEKDAY(schedules.start) + 1,
                DATE_FORMAT(schedules.start, '%H:%i:%s')
            ) AS key_id"),
            DB::raw("JSON_ARRAYAGG(
                JSON_OBJECT(
                    'start', schedules.start,
                    'end', schedules.end,
                    'speciality_id', schedules.speciality_id,
                    'procedure_id', schedules.procedure_id
                )
            ) as data")
        )->groupBy("key_id")->pluck("data", "key_id")
            ->map(function ($schedules, $key_id) use ($doctorSchedules) {
                if (isset($doctorSchedules[$key_id]->speciality_service->speciality_id)) return true;
                $schedules = json_decode($schedules);
                return array_filter($schedules, function ($schedule) use ($doctorSchedules, $key_id) {
                    if (!isset($doctorSchedules[$key_id])) return false;
                    $acceptedProcedures = collect($doctorSchedules[$key_id]["accepted_procedures"])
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
    private static function validateDoctorSchedule(array $doctorSchedule)
    {
        if (Carbon::parse($doctorSchedule["date"])->isBefore(Carbon::today())) {
            throw new Exception('La fecha del horario del doctor es: ' . $doctorSchedule->date . ', esta no puede ser anterior a la fecha actual: ' .  Carbon::today()->toDateString(), Response::HTTP_BAD_REQUEST);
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
    private static function getInitTime(array $doctorSchedule, TypeProgramming $typeProgramming, int $procedures): array
    {
        $hourStart = $doctorSchedule["data"]['start'] ?? null;
        $hourEnd = $doctorSchedule["data"]['end'] ?? null;

        if (!$hourStart || !$hourEnd) {
            throw new Exception('Datos de inicio o fin del horario no encontrados', Response::HTTP_BAD_REQUEST);
        }

        // Convertir horas a minutos
        $durationInMinutes = Helpers::timeToMinutes($typeProgramming->duration);
        $addMinutes = !is_null(self::$addMinutes) ? Helpers::timeToMinutes(self::$addMinutes) : 0;
        $durationInMinutes  = ($durationInMinutes * $procedures) + $addMinutes;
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
            $day = $doctorSchedule["data"]['day'];
            $start = $doctorSchedule["data"]['start'];
            $key = "{$doctorSchedule["doctor_id"]}{$doctorSchedule["consulting_room_id"]}{$doctorSchedule["date"]}$day$start";
            return [$key => $doctorSchedule];
        });
    }

    public function searchDoctorSchedulesByTimeFrequencies(array $input)
    {
        $doctorProcedureIds = gettype($input["doctorProcedureIds"]) == "string" ? json_decode($input["doctorProcedureIds"]) : $input["doctorProcedureIds"];
        $doctorProcedure = DoctorProcedure::whereIn("id", $doctorProcedureIds)->get();
        if (!$doctorProcedure) {
            throw new Exception('El código del doctor-especialidad no existe', Response::HTTP_NOT_FOUND);
        }
        // Consultar los horarios del doctor vinculados a la especialidad y sala de consulta
        self::$doctorSchedules = self::queryDoctorSchedulesByProcedures($doctorProcedure)
            ->whereDate('date', '>=', Carbon::today())
            ->limit($input["amount_days"] * 2)
            ->get();
        return self::byProcedures($doctorProcedure)
            ->byAgreementType($input["agreement_type"])
            ->byTypeMode($input["type_mode"])
            ->getDoctorSchedule();
    }

    public static function queryDoctorSchedulesByProcedures(Collection $procedures): Builder
    {
        // Consultar los horarios del doctor vinculados a la especialidad y sala de consulta
        return DoctorSchedule::with('consulting_room', 'agreementTypes:id', 'typeModes:id', 'acceptedProcedures:id')
            ->whereIn('doctor_id', $procedures->pluck('doctor_id')->toArray())
            // ******************************************************************************************
            // ? Referencia al id de la tabla procedimientos (exámenes) por doctor
            ->where(function ($query) use ($procedures) {
                return $query->whereIn('speciality_id', $procedures->pluck('id')->toArray())
                    ->orWhereNull('speciality_id');
            })
            // ******************************************************************************************
            ->orderBy('date');
    }

    public static function byProcedures(Collection $procedures): self
    {
        self::$doctorSchedules = self::$doctorSchedules->filter(function ($schedule) use ($procedures) {
            $acceptedProcedures = $schedule->acceptedProcedures()
                ->pluck('doctor_procedures.id')->toArray();
            if (is_null($schedule->speciality_id)) {
                $ids = $procedures->pluck('id')->toArray();
                $matches = 0;
                if (count($acceptedProcedures)) {
                    foreach ($ids as $id) {
                        if (in_array($id, $acceptedProcedures)) {
                            $matches++;
                        }
                    }
                    if ($matches) {
                        return true;
                    }
                    return false;
                }
                return false;
            } else {
                return true;
            }
        });
        return new self();
    }

    public static function byAgreementType(int $agreementType): self
    {
        self::$doctorSchedules = self::$doctorSchedules->filter(function ($schedule) use ($agreementType) {
            $agreementTypes = $schedule->agreementTypes()->pluck("resources.id")->toArray();
            $exist = in_array($agreementType, $agreementTypes);
            if (!count($agreementTypes) || $exist) {
                return true;
            }
            return false;
        });
        return new self();
    }

    public static function byTypeMode(int $typeMode): self
    {
        self::$doctorSchedules = self::$doctorSchedules->filter(function ($schedule) use ($typeMode) {
            $typeModes = $schedule->typeModes()->pluck("resources.id")->toArray();
            $exist = in_array($typeMode, $typeModes);
            if (!count($typeModes) || $exist) {
                return true;
            }
            return false;
        });
        return new self();
    }

    public static function setAddMinutes(?string $addMinutes)
    {
        self::$addMinutes = $addMinutes;
        return new self();
    }

    public static function setProcedures($procedures): self
    {
        if (is_int($procedures)) {
            self::$procedures = $procedures;
        } else {
            self::$procedures = gettype($procedures) === 'string' ? json_decode($procedures) : $procedures;
            self::$procedures = count(self::$procedures);
        }
        return new self();
    }
    /**
     * Se traslada la logica que se encontraba en el controlador doctorScheduleController.
     * Elimina los horarios de los doctores individuales y se adapta para que funcione la eliminacion masiva.
     * @author Yulisa Jiménez
     * Fecha modificación: 2025/11/08
     * @param Request $request
     * @return array
     */
    public function deleteSchedules(array $ids, $request)
    {
        $errores = [];
        $eliminados = [];

        foreach ($ids as $id) {

            $doctorSchedule = DoctorSchedule::find($id);

            if (!$doctorSchedule) {
                $errores[] = "El horario con id $id no existe o ya fue eliminado.";
                continue;
            }

            $specialityId = DB::table('accepted_procedures as ap')
                ->join('doctor_procedures as dp', 'dp.id', '=', 'ap.doctor_procedure_id')
                ->where('ap.doctor_schedule_id', $doctorSchedule->id)
                ->value('dp.speciality_id');

            if (!$specialityId) {
                $errores[] = "El horario con id $id no tiene una especialidad asociada.";
                continue;
            }

            $start_date = date("Y-m-d", strtotime($doctorSchedule->date));
            $start_time = date("H:i", strtotime($doctorSchedule->data['start']));
            $end_time   = date("H:i", strtotime($doctorSchedule->data['end']));

            $totalTemporalSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                ->where('start', '>=', "$start_date $start_time")
                ->where('start', '<', "$start_date $end_time")
                ->where('speciality_id', $specialityId)
                ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                ->count();

            $permitTemporalSchedules = TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                ->where('start', '>=', "$start_date $start_time")
                ->where('start', '<', "$start_date $end_time")
                ->where('speciality_id', $specialityId)
                ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                ->whereIn('state', [11, 14, 65])
                ->count();

            if ($totalTemporalSchedules != $permitTemporalSchedules) {
                $errores[] = "El horario con id $id está ocupado. Primero debe liberarlo.";
                continue;
            }

            $pending = PendingSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                ->whereDate('date', $start_date)
                ->where('hour_start', "$start_time:00")
                ->where('hour_end', "$end_time:00")
                ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                ->first();

            if ($pending) {
                $pending->state = "pendiente";
                $pending->save();
            }

            DoctorSchedule::where('id', $id)->delete();

            TemporalSchedule::where('doctor_id', $doctorSchedule->doctor_id)
                ->where('start', '>=', "$start_date $start_time")
                ->where('start', '<', "$start_date $end_time")
                ->where('speciality_id', $specialityId)
                ->where('consulting_room_id', $doctorSchedule->consulting_room_id)
                ->delete();

            HistoryCancelSchedule::create([
                'doctor_id'  => $request->doctor_id,
                'action'     => 'Eliminacion horario',
                'start_date' => Carbon::parse($request->date_start . ' ' . $request->hour_start),
                'end_date'   => Carbon::parse($request->date_start . ' ' . $request->hour_end),
                'user_id'    => $request->rrhh_id,
                'state_id'   => 14
            ]);

            $eliminados[] = $id;
        }

        return [
            'eliminados' => $eliminados,
            'errores' => $errores
        ];
    }
}
