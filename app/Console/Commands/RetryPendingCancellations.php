<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\PendingCancellation;
use App\Services\ServinteService;

class RetryPendingCancellations extends Command
{
    protected $signature = 'pending:cancellations';
    protected $description = 'Reintenta cancelar citas pendientes almacenadas en pending_cancellations';

    public function handle()
    {
       echo ("[Cron] Iniciando reintento de cancelaciones pendientes...\n");
        $pendings = PendingCancellation::where('state', 0)->get();
        if ($pendings->isEmpty()) {
            echo ("No hay cancelaciones pendientes.");
            return Command::SUCCESS;
        }

        $servinte = new ServinteService();

        foreach ($pendings as $pending) {
            $payload = $pending->data;
            echo "Reintentando cancelación para cita: {$pending->appointment_code}\n";
            $response = $servinte->cancelAppointmentCron($payload);
            if (!$response) {
                echo("Error al comunicarse con Servinte para la cita {$pending->appointment_code}.\n");
                continue;
            }else if(isset($response->status)){
               $status = $response->status ?? null;
                if (isset($status['code']) && $status['code'] == '200') {
                    $pending->update(['state' => 1]);
                    echo("Cita {$pending->appointment_code} cancelada correctamente.\n");
                } else {
                    $pending->update(['state' => 0]);
                    echo("Cita {$pending->appointment_code} sigue pendiente de cancelación.\n");
                }
            }                 
            
        }

        Log::info("[Cron] Finalizó el reintento de cancelaciones pendientes.");

        return Command::SUCCESS;
    }

    /**
     * Convierte el payload guardado en PendingCancellation al formato requerido por Servinte
     */
    private function buildServintePayload(PendingCancellation $pending)
    {
        $data = is_array($pending->data)
            ? $pending->data
            : json_decode($pending->data, true);

        return [
            "appointment_type" => $data["appointment_type"] ?? "P",
            "appointmentDocument" => $data["appointmentDocument"] ?? $data["identificacion"] ?? $pending->appointment_code,
            "cancellationObservation" => $data["cancellationObservation"] ?? $data["observation"] ?? "Cancelación vía sistema",
            "cancellationPersonName" => $data["cancellationPersonName"] ?? ($data["first_name"] . " " . $data["last_name"] ?? "Usuario del sistema"),
            "cancellationReason" => $data["cancellationReason"] ?? "06",
            "location" => $data["location"] ?? "01",
            "userCancel" => $data["userCancel"] ?? $data["identificacion"] ?? "00000000",
            "email" => $data["email"] ?? null,
        ];
    }
}
