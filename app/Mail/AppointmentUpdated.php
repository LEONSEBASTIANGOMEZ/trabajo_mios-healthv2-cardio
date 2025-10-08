<?php

namespace App\Mail;

use App\Enums\ModalitiesOfCare;
use App\Utils\GlobalVariableUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AppointmentUpdated extends Mailable
{
    use Queueable, SerializesModels;

    private $client;
    private $consultingRoom;
    private $appointments;
    private $mode;
    private $ubicacion;
    Private $recommendations;

    /**
     * Create a new message instance.
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param string $client
     * @param string $consultingRoom
     * @param array $appointments
     * @param string $mode
     */
    public function __construct(array $data)
    {
        $this->ubicacion = $data["ubicacion"];
        $this->client = $data['client'];
        $this->consultingRoom = $data['consultingRoom'];
        $this->appointments = is_array($data['appointments']) ? $data['appointments'] : $data['appointments']->toArray();
        $this->mode = $data['mode'];
        $this->recommendations = $data['recommendations'] ?? null;
        // if ($data['path_preparation'] != null) {
        //     foreach ($data['path_preparation'] as $key => $path) {
        //         $exists = Storage::exists($path);
        //         if (!$exists) {
        //             continue;
        //         }
        //         $document[] = ['file' => Storage::get($path), 'name' => $data['path_file_name'][$key]];
        //     }
        // }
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

        return $this->view('emails.appointment.updated')
        ->with([
            'client' => $this->client,
            'consultingRoom' => $this->consultingRoom,
            'appointments' => $this->appointments,
            'modality' => $modality,
            'ubicacion' => $this->ubicacion,
            'recommendations' => $this->recommendations,
            
        ]);
    }
}
