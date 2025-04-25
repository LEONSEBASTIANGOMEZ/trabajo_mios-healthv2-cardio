<?php

namespace App\Console\Commands;
use App\Models\ConfirmationSchedule;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Facades\JWTFactory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use App\Mail\AppointmentReminder;
use Illuminate\Http\Response;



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
            ->whereHas('schedule', function($query) use ($end_date) {
                $query->where('fechasolicitudcita', $end_date->copy()->addDays(2)->format('d/m/Y'));
            })
            ->where('send_indicator', 0)
            ->get()
            ->map(function($item) {
                
                return [
                    'appointmentCode' => $item->schedule->appointment_code,
                    'client' => $item->schedule->fullname,
                    'date' => $item->schedule->fechasolicitudcita,
                    'hour' => Carbon::parse ($item->schedule->start)->format('H:i:s'),
                    'specialty' => $item->schedule->speciality_service->name,
                    'procedure' => $item->schedule->procedure->name,
                    'doctor' => $item->schedule->doctor->full_name,
                    'consultingRoom' => $item->schedule->consulting_room->name,
                    'modality' => $item->schedule->mode->name,
                    'patientEmail' => $item->schedule->patientEmail,
                    'id' => $item->id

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
            $errors = 0;
            Log::info('************');
            Log::info(json_encode($confirmations));
            Log::info('************');
            foreach($confirmations as $confirmation)
            {
               try{
                $data = array(
                    'client' => $confirmation->client ?? "",
                    'consultingRoom' => $confirmation->consultingRoom ?? "",
                    'appointments' => [$confirmation] ?? [],
                    'mode' => $confirmation->modality ?? "",
                    'expirationToken' => $token ?? "",
                    'appointmentCode' => $confirmation->appointmentCode ?? "",
                );
                $body = new AppointmentReminder($data);
                $sended = (new NotificationService)->sendEmail($body->render() , $subject, [$confirmation['patientEmail']], [], [], []);
                $updated = ConfirmationSchedule::find($confirmation['id']);
                $updated->send_indicator = 1;
                $updated->save();
                $counter++;
               }catch(Exception $e){
                Log::error('************ HEALTH ERROR 01 *****************************');
                Log::error("Ha ocurrido un error al enviar un correo", $confirmation);
                Log::error('**********************************************************');
                continue;
               }
            }
              return $this->info(json_encode( [
                "message" => "Se han envíado {$counter} correos, Han fallado {$errors}",
                "status_code" => Response::HTTP_OK
            ]));
        }catch(Exeption $ex){
            Log::error('************ HEALTH ERROR 02 *********************************');
            Log::error("Ha ocurrido un error al gestionar los correos", $ex);
            Log::error('**********************************************************');
            return $this->info(json_encode( [
                "message" => "Ha ocurrido un error al gestionar los correos: " . $ex->getMessage(),
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR 
            ]));
        }
    }
}
