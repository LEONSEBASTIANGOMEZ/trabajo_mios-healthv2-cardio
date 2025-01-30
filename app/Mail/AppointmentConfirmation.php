<?php

namespace App\Mail;

use App\Utils\GlobalVariableUtil;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    private $dataClient;
    private $campaign_id;
    private $campaign_name;
    private $room_name;
    private $start;
    private $procedure_name;
    private $path_preparation;
    private $procedure_id;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($dataClient,$campaign_id,$campaign_name,$room_name,$start,$procedure_name,$path_preparation,$procedure_id)
    {
        $this->dataClient = $dataClient;
        $this->campaign_id = $campaign_id;
        $this->campaign_name = $campaign_name;
        $this->room_name = $room_name;
        $this->start = $start;
        $this->procedure_name = $procedure_name;
        $this->path_preparation = $path_preparation;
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
            'dataClient' => $this->dataClient,
            'campaign_id' => $this->campaign_id,
            'campaign_name' => $this->campaign_name,
            'room_name' => $this->room_name,
            'start' => $this->start,
            'procedure_name' => $this->procedure_name,
            'path_preparation' => $this->path_preparation
        ]);
    }
}
