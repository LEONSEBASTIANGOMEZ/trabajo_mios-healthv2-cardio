<?php

namespace App\Http\Controllers;

use App\Managers\ProcessServinteDataManager;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use IntlChar;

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
        // try {
            switch ($stage) {
                case "NORMAL":
                    $response = ProcessServinteDataManager::normalStage($request);
                    break;
                case "SEGMENT-RESERVE":
                    $response = ProcessServinteDataManager::segmentReserveStage($request);
                    break;
                case "SEGMENT-SCHEDULE":
                    $response = ProcessServinteDataManager::segmentScheduleStage($request);
                    break;
                case "EXTRA":
                    $response = ProcessServinteDataManager::extraStage($request);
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
        // } catch (Exception $e) {
        //     $message = json_decode($e->getMessage());
        //     $statusCode = $e->getCode();
        //     $statusCode = $statusCode && strlen((string) $statusCode) == 3
        //     ? $statusCode : Response::HTTP_INTERNAL_SERVER_ERROR;

        //     if ($statusCode == Response::HTTP_INTERNAL_SERVER_ERROR) {
        //         Log::error("{$e->getMessage()}\n{$e->getTraceAsString()}");
        //     }
        //     return response()->json([
        //         'message' => $message ?? $e->getMessage(),
        //     ], $statusCode);
        // }
    }
}
