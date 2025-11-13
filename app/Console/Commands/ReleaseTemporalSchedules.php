<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ReleaseTemporalSchedules extends Command
{
    
    protected $signature = 'schedules:release-temporal';

    protected $description = 'Libera los registros temporales de la tabla temporal_schedules que llevan más de 15 minutos con state=12 y sin schedule_id.';


    public function handle()
    {
        try {
            $expiredTime = Carbon::now()->subMinutes(15);

            $updated = DB::table('temporal_schedules')
                ->where('state', 12)
                ->whereNull('schedule_id')
                ->where('created_at', '<=', $expiredTime)
                ->update([
                    'state' => 11,
                    'updated_at' => now(),
                ]);

            Log::info("[ReleaseTemporalSchedules] Registros liberados: {$updated}");

            $this->info("Liberación ejecutada. Registros afectados: {$updated}");

        } catch (\Throwable $e) {

            Log::error("[ReleaseTemporalSchedules] Error ejecutando el cron: {$e->getMessage()}", [
                'exception' => $e
            ]);

            $this->error("Error ejecutando el cron. Revisa el log.");
        }
    }
}