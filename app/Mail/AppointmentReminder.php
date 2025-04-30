<?php

namespace App\Mail;

use App\Enums\ModalitiesOfCare;
use App\Utils\GlobalVariableUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;


class AppointmentReminder extends Mailable
{
    use Queueable, SerializesModels;

    private $client;
    private $consultingRoom;
    private $appointments;
    private $mode;
    private $expirationToken;
    private $appointmentCode;

    /**
     * Create a new message instance.
     * @author Yulisa Jiménez 
     *
     * @param string $client
     * @param string $consultingRoom
     * @param array $appointments
     * @param string $mode
     */
    public function __construct(array $data)
    {
        $this->client = $data['client'];
        $this->consultingRoom = $data['consultingRoom'];
        $this->appointments = is_array($data['appointments']) ? $data['appointments'] : $data['appointments']->toArray();
        $this->mode = $data['mode'];
        $this->expirationToken = $data['expirationToken'];
        $this->appointmentCode = $data['appointmentCode'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $confirmationUrl = env('FRONT_PORTAL_PUBLICO') . '/confirmacion-asistencia/' .   $this->expirationToken  .'/' . $this->appointmentCode;
        $modality = "Presencial";
        if ($this->mode == ModalitiesOfCare::WEB) {
            $modality = "Teleconsulta";
        }
        return $this->view('emails.appointment.reminder')
        ->with([
            'client' => $this->client,
            'consultingRoom' => $this->consultingRoom,
            'appointments' => $this->appointments,
            'modality' => $modality,
            'confirmationUrl' => $confirmationUrl
        ]);
    }
}
