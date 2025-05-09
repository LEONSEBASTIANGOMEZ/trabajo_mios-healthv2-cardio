<?php

namespace App\Http\Controllers;

use App\Models\PendingSchedule;
use Illuminate\Http\Request;

class PendingSchedulesController extends Controller
{
    //
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 5);
        $page = $request->get('page', 1);

        $pendingSchedules = PendingSchedule::paginate($perPage, ['*'], 'page', $page);

        return response()->json($pendingSchedules);
    }
}
