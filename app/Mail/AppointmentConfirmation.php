<?php

namespace App\Mail;

use App\Enums\ModalitiesOfCare;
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
    private $mode;

    /**
     * Create a new message instance.
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $client
     * @param string $consultingRoom
     * @param array $appointments
     * @param string $mode
     */
    public function __construct(string $client, string $consultingRoom, array $appointments, string $mode)
    {
        $this->client = $client;
        $this->consultingRoom = $consultingRoom;
        $this->appointments = $appointments;
        $this->mode = $mode;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $view = $this->view('emails.appointment.confirmation.on-site');
        if ($this->mode == ModalitiesOfCare::WEB) {
            $view = $this->view('emails.appointment.confirmation.teleconsult');
        }
        return $view->with([
            'client' => $this->client,
            'consultingRoom' => $this->consultingRoom,
            'appointments' => $this->appointments,
        ]);
    }
}
