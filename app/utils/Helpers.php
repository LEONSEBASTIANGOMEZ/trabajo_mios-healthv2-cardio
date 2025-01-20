<?php

namespace App\utils;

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
}
