<?php

namespace App\Mail;

use App\Utils\GlobalVariableUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    private $client;
    private $consultingRoom;
    private $appointments;
    private $procedure_id;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($client,$consultingRoom,$appointments,$procedure_id)
    {
        $this->client = $client;
        $this->consultingRoom = $consultingRoom;
        $this->appointments = $appointments;
        $this->procedure_id = $procedure_id;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $view = $this->view('emails.appointment.confirmation.on-site');
        if ($this->procedure_id == GlobalVariableUtil::TELECONSULTA) {
            $view = $this->view('emails.appointment.confirmation.teleconsult');
        }
        return $view->with([
            'client' => $this->client,
            'consultingRoom' => $this->consultingRoom,
            'appointments' => $this->appointments,
        ]);
    }
}
