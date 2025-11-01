<?php

namespace App\Http\Controllers;

use App\Helpers\ArrayHelper;
use App\Models\Company;
use App\Models\ConsultingRoom;
use App\Models\Doctor;
use App\Models\Procedure;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\SpecialityService;
use App\Models\TypeProgramming;
use App\Services\ServinteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Carbon\Carbon;

class ConsultAppointmentController extends Controller
{
    protected $servinteService;

    public function __construct(ServinteService $servinteService)
    {
        $this->servinteService = $servinteService;
    }
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'idcita' => 'required|string',
        ]);
        $response = ArrayHelper::replaceNullValues($this->servinteService->consultAppointment($request->all()));
        
        return response()->json($response);
    }
}
