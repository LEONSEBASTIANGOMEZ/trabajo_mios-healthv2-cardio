<?php

namespace App\Http\Controllers;

use App\BackofficeTask;
use Illuminate\Http\Request;

class BackofficeTaskController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 5);
        $page = $request->get('page', 1); 

        $pendingSchedules = BackofficeTask::paginate($perPage, ['*'], 'page', $page);

        return response()->json($pendingSchedules);
    }
}
