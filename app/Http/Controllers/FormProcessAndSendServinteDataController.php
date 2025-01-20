<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\utils\Helpers;
use Illuminate\Http\Request;

class FormProcessAndSendServinteDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $durations = DoctorSchedule::with("typeProgramming:id,duration")
        ->whereIn("id", $request->idExamen)
        ->pluck("typeProgramming.duration");
        $totalDuration = Helpers::SumDurations($durations);
    }
}
