<?php

namespace App\Console\Commands;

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
        $data = [
            'codigoMedico',     
            'codigoEspecialidad',
            'fechaInicial',
            'fechaFinal',
            'codigoSede'      
        ];

       
        $servicio = app(\App\Services\ServinteService::class); 
        $response = $servicio->syncSchedules($data);

        if (isset($response['data']) && is_array($response['data'])) {
            $available_schedule = array_filter($response['data'], function ($schedule) {
                return empty($schedule['id_cita']);
            });

            $this->info('Agendas sin cita encontradas: ' . count($available_schedule));

            foreach ($available_schedule as $schedule) {
                DB::table('pending_schedules')->insert([
                    'doctor_id'          => $schedule['codigoMedico'],
                    'consulting_room_id' => $schedule['codigoConsultorio'] ?? null,
                    'hour_start'         => $schedule['horaInicio'],
                    'date'               => $schedule['fecha'],
                ]);
            }
        } else {
            $this->warn('No se recibieron agendas válidas desde Servinte.');
            Log::warning('Respuesta vacía o inválida al consultar agendas.');
        }

        return Command::SUCCESS;
    }
 

      

        //Consultar servicio de servinte, filtrar las agendas que tengan la id_cita = null
        // (Controlador) Se valida de existe una agenda, si existe se actualiza el registro de schedules
        //Validar la disponibilidad de la agenda en la tabla de doctor_schedule
        //Almacenar las citas que pasen el filtro en la tabla de preinserción 
        
         
    
}
