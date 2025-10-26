<?php

namespace App\Console\Commands;

use App\Managers\PendingSchedulesManager;
use App\Models\Doctor;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;


class SyncSchedulesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:schedules';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sincronización de agendas entre servinte y soul';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
      return true;
       try{
        $doctors = Doctor::get(); 
        $start_date = Carbon::now('America/Bogota');
        $end_date = $start_date->copy()->addMonths(6);
        foreach($doctors as $doctor){
          $payload = array(
            'codigoMedico' => $doctor->code,
            'fechaInicial' => $start_date->format('Y-m-d'),
            'fechaFinal' => $end_date->format('Y-m-d')
          );
          (new PendingSchedulesManager())->syncDoctorSchedules($payload);
        }
       
       }catch(Exception $ex){
         Log::error('Ha ocurrido un error al intentar ejecutar la tarea de sincronizar agendas: error sync-0 ', $ex);
       }
    }
}
