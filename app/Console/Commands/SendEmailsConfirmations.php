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
use App\Services\GraphService;
use Exception;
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
    private $graphService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(GraphService $graphService)
    {
        parent::__construct();
        $this->graphService = $graphService;
    }

    /**
    * (Portal público)Envía correos de recordatorios de citas médicas programadas.
    * Recorre las agendas pendientes, envía la notificación
    * y actualiza el indicador de envío de cada confirmación.
    * @author Yulisa Jiménez Ramos
    * @date 22-04-2025
    * @return void
    */
    public function handle()
    {
        try{
            $current_date = Carbon::now()->timezone('America/Bogota');

            $date_one = $current_date->copy()->addDay(1)->toDateString(); 
            $date_two = $current_date->copy()->addDays(2)->toDateString();

            $confirmations = ConfirmationSchedule::with([
                'schedule.speciality_service',
                'schedule.procedure',
                'schedule.doctor',
                'schedule.mode',
                'schedule.consulting_room'
            ])
            ->whereHas('schedule', function($query) use ($date_one, $date_two) {
            $query->whereDate('start', $date_one)->orWhereDate('start', $date_two);
            })
            ->where('send_indicator', 0)
            ->get()
            ->map(function($item) {
                return [
                    'appointmentCode' => $item->schedule->appointment_code,
                    'client' => $item->schedule->patientName,
                    'date' => Carbon::parse ($item->schedule->start)->format('Y-m-d'),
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
             'iat' => $current_date->copy()->timestamp,
             'exp' => $current_date->copy()->addHours(24)->timestamp,

            );
            $payload = JWTFactory::customClaims($expiration_info)->make();
            $token = JWTAuth::encode($payload)->get();
            $subject = 'Recordatorio de cita';
            $counter = 0;
            $errors = 0;
            foreach($confirmations as $confirmation)
            {
               try{
                $data = array(
                    'client' => $confirmation['client'] ?? "",
                    'consultingRoom' => $confirmation['consultingRoom'] ?? "",
                    'appointments' => [$confirmation] ?? [],
                    'mode' => $confirmation['modality'] ?? "",
                    'expirationToken' => $token ?? "",
                    'appointmentCode' => $confirmation['appointmentCode'] ?? "",
                );

                $body = new AppointmentReminder($data);
                //$sended = (new NotificationService)->sendEmail($body->render() , $subject, [$confirmation['patientEmail']], [], [], []);
                $this->graphService->sendMail($confirmation['patientEmail'], $subject, $body->render());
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
        }catch(Exception $ex){
            Log::error('************ HEALTH ERROR 02 *********************************');
            Log::error("Ha ocurrido un error al gestionar los correos", $ex);
            Log::error('**************************************************************');
            return $this->info(json_encode( [
                "message" => "Ha ocurrido un error al gestionar los correos: " . $ex->getMessage(),
                "status_code" => Response::HTTP_INTERNAL_SERVER_ERROR 
            ]));
        }
    }
}
