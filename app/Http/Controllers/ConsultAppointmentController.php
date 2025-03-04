<?php

namespace App\Http\Controllers;

use App\Services\ServinteService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ConsultAppointmentController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'identificacion' => 'string|nullable',
            'idcita' => 'required|string',
        ]);

        $response = (new ServinteService)->history($request->all());

        if ($response->status != Response::HTTP_OK) {
            return response()->json($response->status, $response->status['code']);
        }

        if (count($response->appointmentHistory)) {
            $appointmentHistory = $response->appointmentHistory[0];
            foreach ($appointmentHistory as $key => $value) {
                $response->$key = $value;
            }
        }

        unset($response->appointmentHistory);

        return response()->json($response);
    }
}
