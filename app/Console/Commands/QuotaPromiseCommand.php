<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class QuotaPromiseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'interest:arrears';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'JOB para calculo de intereses moratorios.';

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
     *  Esta funcion se encuentra en el helper
     * @return int
     */
    public function handle()
    {
        interestArrears();

    }
}
