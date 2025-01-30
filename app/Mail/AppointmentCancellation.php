<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentCancellation extends Mailable
{
    use Queueable, SerializesModels;

    private $specialty_name;
    private $doctor_name;
    private $date;
    private $time;
    private $room;
    private $appointment_code;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($specialty_name, $doctor_name, $date, $time, $room, $appointment_code)
    {
        $this->specialty_name = $specialty_name;
        $this->doctor_name = $doctor_name;
        $this->date = $date;
        $this->time = $time;
        $this->room = $room;
        $this->appointment_code = $appointment_code;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.appointment.cancellation')
        ->with([
            'specialty_name' => $this->specialty_name,
            'doctor_name' => $this->doctor_name,
            'date' => $this->date,
            'time' => $this->time,
            'room' => $this->room,
            'appointment_code' => $this->appointment_code
        ]);
    }
}
