<?php

namespace App\Http\Controllers;

use App\Models\PendingSchedule;
use Exception;
use Illuminate\Http\Request;

class PendingSchedulesController extends Controller
{
    /**
     * Retorna las listas pendientes de acuerdo a lo recibido
     * @author:  Yulisa Jiménez
     * Fecha creación:  2025/05/13
     * @param request  
     * @return json
     */
    public function index(Request $request)
    {   
        try {
            $pendingSchedules = PendingSchedule::where('doctor_id', $request->doctor_id)
                ->where('speciality_id', $request->speciality_id)
                ->where('state', 'pendiente')
                ->whereMonth('date', $request->month)
                ->get();
            return response()->json(["pending_schedules" => $pendingSchedules], 200);
        } catch (Exception $ex) {
            return response()->json(["message" => "Ha ocurrido un error al intentar obtener la lista de agendas pendientes: {$ex}"], 500);
        }
    }
}
