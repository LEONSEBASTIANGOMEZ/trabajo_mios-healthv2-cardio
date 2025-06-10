<?php

namespace App\Managers;

use App\Enums\ScheduleStates;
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
    private $dateTimeList;

    public function __construct(array $data, array $dateTimeList = [])
    {
        $this->data = $data;
        $this->startTime = "";
        $this->dateTimeList = $dateTimeList;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function validateReservation()
    {
        return TemporalSchedule::getTemporalSchedule(
            $this->data["doctor_id"],
            $this->data["consulting_room_id"],
            $this->data["start_date"],
            $this->data["programming_type_id"],
            $this->data["client_id"],
            TemporalScheduleManager::statusRequired('Cancelada'),
            $this->data["specialty_id"]
        );
    }

    public function validateSchedule(): bool
    {
        $exist_schedule = Schedule::where('doctor_id',$this->data["doctor_id"])
        ->where('start',$this->data["start_date"])
        ->where('procedure_id',$this->data["procedure_id"])
        ->where('consulting_room_id',$this->data["consulting_room_id"])
        ->where('state', ScheduleStates::CONFIRMED_STATE)->first();

        return isset($exist_schedule);
    }

    public function searchProceduresForSegmented(): Collection
    {
        $startDateTime = Carbon::parse($this->data["start_date"]);
        $this->startTime = $startDateTime->format("H:i");
        $doctorSchedules = DoctorSchedule::with('acceptedProcedures')
        ->where(function ($query) {
            $query->where('speciality_id', $this->data['specialty_id'])
            ->orWhereNull('speciality_id');
        })->where('consulting_room_id', $this->data['consulting_room_id'])
        ->where('doctor_id', $this->data['doctor_id'])
        ->whereDate('date', '>=', $startDateTime->format("Y-m-d"));

        $doctorSchedules = $doctorSchedules->where(function ($query) {
            foreach ($this->dateTimeList as $dateTime) {
                [$date, $time] = explode(" ", $dateTime);
                $query = $query->orWhere(function ($query) use ($date, $time) {
                    $query->whereDate('date', $date)
                    ->whereTime(
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.start\"))"),
                        "<=", "$time:00.000000"
                    )->whereTime(
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`data`, \"$.end\"))"),
                        ">=", $time
                    );
                });
            }
        });

        return $doctorSchedules->get();
    }
}
