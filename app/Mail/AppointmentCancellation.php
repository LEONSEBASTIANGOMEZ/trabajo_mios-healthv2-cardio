<?php

namespace App\Mail;

use App\Enums\ModalitiesOfCare;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentCancellation extends Mailable
{
    use Queueable, SerializesModels;

    private $client;
    private $consultingRoom;
    private $appointments;
    private $mode;
    private $ubicacion;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {   
        $this->ubicacion = $data['ubicacion'];
        $this->client = $data['client'];
        $this->consultingRoom = $data['consultingRoom'];
        $this->appointments = is_array($data['appointments']) ? $data['appointments'] : $data['appointments']->toArray();
        $this->mode = $data['mode'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $modality = "Presencial";
        if ($this->mode == ModalitiesOfCare::WEB) {
            $modality = "Teleconsulta";
        }
        return $this->view('emails.appointment.cancellation')
        ->with([
            'client' => $this->client,
            'consultingRoom' => $this->consultingRoom,
            'appointments' => $this->appointments,
            'modality' => $modality,
            'ubicacion' =>  $this->ubicacion
        ]);
    }
}
