<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;

class BreakPromiseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'promises:break';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'JOB para pasar promesas a estado "roto"';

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
        $promesas_pendientes = DB::table('promises')->where('promise_state_id',22);
        $cantidad_encontradas = $promesas_pendientes->count();
        $promesas_pendientes->update(['promise_state_id'=>24]);
        $this->info('Se han actualizado '.$cantidad_encontradas.' promesas pendientes a promesas rotas.');
        \Log::info('Se han actualizado '.$cantidad_encontradas.' promesas pendientes a promesas rotas.');
    }
}
