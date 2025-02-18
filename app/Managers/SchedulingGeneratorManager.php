<?php

namespace App\Managers;

use App\Enums\TimeFrequencies;
use App\Models\DoctorSchedule;
use App\Models\Schedule;
use App\Models\TemporalSchedule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SchedulingGeneratorManager
{
    private $data;

    private $startTime;

    public function __construct(array $data)
    {
        $this->data = $data;
        $this->startTime = "";
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function validateReservation(): bool
    {
        return TemporalSchedule::getTemporalSchedule(
            $this->data["doctor_id"],
            $this->data["consulting_room_id"],
            $this->data["start_date"],
            $this->data["programming_type_id"],
            $this->data["client_id"],
            TemporalScheduleManager::statusRequired('Cancelada')
        );
    }

    public function validateSchedule(): bool
    {
        $exist_schedule = Schedule::where('doctor_id',$this->data["doctor_id"])
        ->where('start',$this->data["start_date"])
        ->whereIn('procedure_id',$this->data["procedure_id"])
        ->where('consulting_room_id',$this->data["consulting_room_id"])
        ->first();

        return isset($exist_schedule);
    }

    public function searchProceduresForSegmented(): Collection
    {
        if (in_array($this->data['time_frequency'], [TimeFrequencies::WEEKLY,TimeFrequencies::DIARY])) {
            $this->data['number_days'] *= 2;
        }
        $startDateTime = Carbon::parse($this->data["start_date"]);
        $this->startTime = $startDateTime->format("H:i");
        $doctorSchedules = DoctorSchedule::with('acceptedProcedures')
        ->where(function ($query) {
            $query->where('speciality_id', $this->data['specialty_id'])
            ->orWhereNull('speciality_id');
        })->where('consulting_room_id', $this->data['consulting_room_id'])
        ->where('doctor_id', $this->data['doctor_id'])
        ->whereDate('date', '>', $this->data['start_date']);

        if ($this->data['time_frequency'] == TimeFrequencies::WEEKLY) {
            $doctorSchedules = $doctorSchedules->whereIn(
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.day\"))"),
                $this->data['weekdays']
            )->whereTime(
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.start\"))"),
                            "<=", "$this->startTime:00.000000"
            )->whereTime(
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.end\"))"),
                ">=", $this->startTime
            )->limit($this->data['number_days']);
        } else {
            $doctorSchedules = $doctorSchedules->where(function ($query) use ($startDateTime) {
                for ($i=0; $i < $this->data['number_days']; $i++) {
                    if ($this->data['time_frequency'] == TimeFrequencies::DIARY) {
                        $startDateTime = $startDateTime->addDay();
                    } else if ($this->data['time_frequency'] == TimeFrequencies::FORTNIGHTLY) {
                        $startDateTime = $startDateTime->addDays(14);
                    } else {
                        $startDateTime = $startDateTime->addMonth();
                    }
                    $query = $query->orWhere(function ($query) use ($startDateTime) {
                        $query->whereDate('date', $startDateTime->toDateString())
                        ->whereTime(
                            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.start\"))"),
                            "<=", "$this->startTime:00.000000"
                        )->whereTime(
                            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.end\"))"),
                            ">=", $this->startTime
                        );
                    });
                }
            });
        }

        return $doctorSchedules->get();
    }
}
