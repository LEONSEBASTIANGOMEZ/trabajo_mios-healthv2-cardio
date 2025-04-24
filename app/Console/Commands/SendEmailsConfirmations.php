<?php

namespace App\Console\Commands;
use App\Models\ConfirmationSchedule;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Facades\JWTFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Console\Command;

class SendEmailsConfirmations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendEmails:confirmations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía correo de confirmación a los pacientes';
    private $notificationService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try{
            $end_date = Carbon::now()->timezone('America/Bogota');

            $confirmations = ConfirmationSchedule::with([
                'schedule.speciality_service',
                'schedule.procedure',
                'schedule.doctor',
                'schedule.mode',
                'schedule.consulting_room'
            ])
            ->whereHas('schedule', function($query) {
                $query->whereDate('fechasolicitudcita', $end_date->copy()->addDays(2)->format('d/m/Y'));
            })
            ->where('send_indicator', 0)
            ->get()
            ->map(function($item) {
                return [
                    'appointmentCode' => $item->schedule->appointment_code,
                    'client' => $item->schedule->fullname,
                    'date' => $item->schedule->fechasolicitudcita,
                    'hour' => $item->schedule->start,
                    'speciality' => $item->schedule->speciality->name,
                    'procedure' => $item->schedule->procedure->name,
                    'doctor' => $item->schedule->doctor->full_name,
                    'consultingRoom' => $item->schedule->consultingRoom->name,
                    'modality' => $item->schedule->resource->name
                ];
            });
            $expiration_info = array( 
             'sub' => '',
             'iat' => $end_date->copy()->timestamp,
             'exp' => $end_date->copy()->addHours(24)->timestamp,

            );
            $payload = JWTFactory::customClaims($expiration_info)->make();
            $token = JWTAuth::encode($payload)->get();
            $subject = 'Recordatorio de cita';
            $counter = 0;
            foreach($confirmations as $confirmation)
            {
                $data = array(
                    'client' => $confirmation->schedule->client,
                    'consultingRoom' => $confirmation->schedule->consultingRoom,
                    'appointments' => $confirmation->schedule,
                    'mode' => $confirmation->schedule->modality,
                    'expirationToken' => $token,
                    'appointmentCode' => $confirmation->schedule->appointmentCode,

                );
                $body = new AppointmentReminder($data);
                $sended = (new NotificationService)->sendEmail($body->render() , $subject, [$confirmation->schedule->patientEmail], [], [], []);

                $counter++;
            }
              return response()->json( [
                "message" => "Se han envíado {$counter}",
                "status_code" => Response::HTTP_OK
            ]);
        }catch(Exeption $ex){
             return $ex;
        }
    }
}
