<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Campaign;
use Carbon\Carbon;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;
use App\utils\GlobalVariableUtil; 
use Illuminate\Support\Facades\DB;

class SendMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:message';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envia un correo electronico y SMS 1 día antes de la fecha de la cita';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(NotificationService $notificationServices)
    {
        $this->notificationServices = $notificationServices;
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $date = Carbon::now()->timezone('America/Bogota')->addDay()->format('Y-m-d');
        $now = Carbon::now()->timezone('America/Bogota')->format('Y-m-d');
        $dates = DB::table('SMS_Confirmacion')->where('FechaCita', '>=', ($date.' '.'00:00:00'))
        ->where('FechaCita', '<=', ($date.' '.'23:59:59'))->get();
        
        foreach ($dates as $value) {
            $toSms = [];
            $bodySms='';
            $bodySms = $value->Mensaje;
            $phone = '';
            $phone = substr($value->Telefono, 2);
            array_push($toSms, $phone);
            try {                
                $this->notificationServices->sendSms($toSms, $bodySms, 1);                
            } catch (\Throwable $th) {
                Log::error('Ocurrio un error al intentar enviar el sms: ' . $th);
            }            
        }
        
    }
}
