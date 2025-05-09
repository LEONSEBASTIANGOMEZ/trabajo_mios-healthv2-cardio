<?php

namespace App\Console\Commands;

use App\Services\ServinteService;
use Illuminate\Console\Command;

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
    public function __construct(ServinteService $servinteService)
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
        //Consultar servicio de servinte, filtrar las agendas que tengan la id_cita = null
        // (Controlador) Se valida de existe una agenda, si existe se actualiza el registro de schedules
        //Validar la disponibilidad de la agenda en la tabla de doctor_schedule
        //Almacenar las citas que pasen el filtro en la tabla de preinserción 
    }
   
}
