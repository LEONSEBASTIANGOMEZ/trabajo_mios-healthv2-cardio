<?php

namespace App\Utils;

use App\Enums\TimeFrequencies;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class DateTimeMap
{
    /**
     * Máximo de fechas extra
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    const MAX_EXTRAS = 2;

    const DATE_FORMAT = "Y-m-d H:i";

    /**
     * Máximo de filas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    private $maxAppointments;

    /**
     * Fecha inicial
     *
     * @var \Illuminate\Support\Carbon
     */
    private $startDateTime;

    /**
     * Matriz de fechas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var array
     */
    private $map;

    /**
     * Lista de fechas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     * @var array
     */
    private $list;

    private $weekdays;
    private $timeFrequency;

    /**
     * constructor
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $startDateTime
     * @param int $maxRows
     * @param string $timeFrequency
     * @param null|array $weekdays
     */
    public function __construct(string $startDateTime, int $maxAppointments, string $timeFrequency, ?array $weekdays = [])
    {
        $this->startDateTime = Carbon::parse($startDateTime);
        $this->maxAppointments = $maxAppointments;
        $this->map[$this->startDateTime->format(self::DATE_FORMAT)] = [];
        $this->list = [$this->startDateTime->format(self::DATE_FORMAT)];
        $this->weekdays = is_null($weekdays) ? [] : $weekdays;
        $this->timeFrequency = $timeFrequency;
    }

    /**
     * Genera una matriz de fechas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return self
     */
    public function generateMap(): self
    {
        if ($this->timeFrequency == TimeFrequencies::DIARY) {
            $date = $this->startDateTime;
            for ($i=0; $i < $this->maxAppointments; $i++) {
                $date = $this->setDaysToAdd($date);
                $this->list[] = $date->format(self::DATE_FORMAT);
                $extras = [];
                $this->map[$date->format(self::DATE_FORMAT)] = $extras;
            }
        } else if ($this->timeFrequency == TimeFrequencies::WEEKLY && count($this->weekdays) > 1) {
            $baseWeekdays = [];
            foreach ($this->weekdays as $dayOfWeek) {
                $daysToMove = $dayOfWeek - $this->startDateTime->dayOfWeekIso;
                $day = clone $this->startDateTime->addDays($daysToMove);
                $baseWeekdays[] = $daysToMove > 0 ? $day : $day->addDays(7);
            }
            foreach ($baseWeekdays as $date) {
                $this->list[] = $date->format(self::DATE_FORMAT);
                $extras = [];
                $this->map[$date->format(self::DATE_FORMAT)] = $extras;
            }
            $this->maxAppointments -= count($baseWeekdays);
            $nextDay = 0;
            for ($i=0; $i < $this->maxAppointments; $i++) {
                $date = $this->setDaysToAdd($baseWeekdays[$nextDay]);
                $this->list[] = $date->format(self::DATE_FORMAT);
                $extras = [];
                $this->map[$date->format(self::DATE_FORMAT)] = $extras;
                if ($nextDay < (count($baseWeekdays) - 1)) {
                    $nextDay++;
                } else {
                    $nextDay = 0;
                }
            }
        } else {
            $daysToMove = 0;
            if ($this->timeFrequency == TimeFrequencies::WEEKLY && count($this->weekdays) == 1) {
                $daysToMove = $this->weekdays[0] - $this->startDateTime->dayOfWeekIso;
            }
            $date = $this->startDateTime->addDays($daysToMove);
            for ($i=0; $i < $this->maxAppointments; $i++) {
                $date = $this->setDaysToAdd($date);
                $dateBase = clone $date;
                $this->list[] = $date->format(self::DATE_FORMAT);
                $extras = [];
                for ($j=0; $j < self::MAX_EXTRAS; $j++) {
                    $extra = clone $dateBase;
                    $extra = $j ? $extra->subDay() : $extra->addDay();
                    $extra = $extra->format(self::DATE_FORMAT);
                    $this->list[] = $extra;
                    $extras[] = $extra;
                }
                $this->map[$date->format(self::DATE_FORMAT)] = $extras;
            }
        }
        return $this;
    }

    private function setDaysToAdd(Carbon $date): Carbon
    {
        switch ($this->timeFrequency) {
            case TimeFrequencies::DIARY:
                $date->addDay();
                break;

            case TimeFrequencies::WEEKLY:
                $date->addDays(7);
                break;

            case TimeFrequencies::FORTNIGHTLY:
                $date->addDays(14);
                break;

            case TimeFrequencies::MONTHLY:
                $date->addMonth();
                break;

            default:
                throw new Exception(json_encode([
                    "message" => "La frecuencia de tiempo o existe",
                    "error" => "La frecuencia de tiempo o existe"
                ]), Response::HTTP_BAD_REQUEST);
        }
        return $date;
    }

    /**
     * Retorna la matriz de fechas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return array
     */
    public function getMap(): array
    {
        return $this->map;
    }

    /**
     * Retorna la lista de fechas
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return array
     */
    public function getList(): array
    {
        return $this->list;
    }
}
