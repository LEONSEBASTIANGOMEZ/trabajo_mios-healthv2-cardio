<?php

namespace App\Utils;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Helpers
{
    /**
     * Suma la duración de los exámenes
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param Collection $durations
     * @return string
     */
    public static function SumDurations(Collection $durations) : string
    {
        $total = Carbon::now()->hour(0)->minute(0);
        $durations->each(function ($duration) use ($total) {
            $duration = explode(":", $duration);
            $total->addHours($duration[0]);
            $total->addMinutes($duration[1]);
        });

        return $total->format("H:i");
    }

    /**
     * Multiplica la duración de los exámenes
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $duration
     * @param integer $quantity
     * @return string
     */
    public static function multiplyDuration(string $duration, int $quantity): string
    {
        $duration = explode(":", $duration);
        $total = Carbon::now()->hour(0)->minute(0);
        $total->addHours($duration[0] * $quantity);
        $total->addMinutes($duration[1] * $quantity);

        return $total->format("H:i");
    }

    // Convertir tiempo en formato "HH:MM" a minutos
    public static function timeToMinutes($time)
    {
        list($hours, $minutes) = explode(':', $time);
        return ($hours * 60) + $minutes;
    }

    // Convertir minutos a formato "HH:MM:SS"
    public static function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60);
        $minutes = $minutes % 60;
        return sprintf('%02d:%02d:00', $hours, $minutes);
    }
}
