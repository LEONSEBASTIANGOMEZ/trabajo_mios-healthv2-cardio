<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PatientCreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    private $nombre;
    private $fecha;

    public function __construct(array $data)
    {
        $this->nombre = $data['nombre'];
        $this->fecha = $data['fecha'];
    }

    public function build()
    {
        return $this->subject('Registro Exitoso en la Plataforma de Pacientes')
                    ->view('emails.patient.patientNotification')
                    ->with([
                        'nombre' => $this->nombre,
                        'fecha' => $this->fecha
                    ]);
    }
}