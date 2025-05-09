<?php

namespace App\Console\Commands;

use App\Models\Doctor;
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
        $doctors = Doctor::with('specialties')->limit(5)->get(); 
        echo json_encode($doctors);
        return;
    }
}
