<?php

namespace App\Http\Controllers;

use App\Managers\ProcessServinteDataManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FormProcessAndSendServinteDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(string $stage, Request $request)
    {
        switch ($stage) {
            case "NORMAL":
                $response = ProcessServinteDataManager::normalStage($request);
                break;
            case "SEGMENT":
                $response = ProcessServinteDataManager::segmentStage($request);
                break;
            case "MULTI_PROCEDURES":
                $response = ProcessServinteDataManager::multiProceduresStage($request);
                break;
            case "CANCEL":
                $response = ProcessServinteDataManager::cancelStage($request);
                break;
            default:
                return response()->json([
                    'message' => 'Invalid stage',
                ], Response::HTTP_BAD_REQUEST);
        }
        return response()->json($response, $response["status_code"]);
    }
}
