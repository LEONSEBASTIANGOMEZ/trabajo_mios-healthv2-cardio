<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DisableBrokenPromisesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'promises:disable';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Job para deshabilitar promesas en estado "roto"';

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
        $prometas_rotas = DB::table('promises')->where('promise_state_id', 24);
        $cantidad_encontradas = $prometas_rotas->count();
        $prometas_rotas->update(['promise_state_id'=>162]);
        $this->info('Se han inhabilitado '.$cantidad_encontradas.' promesas rotas.');
        Log::info('Se han inhabilitado '.$cantidad_encontradas.' promesas rotas.');
    }
}
