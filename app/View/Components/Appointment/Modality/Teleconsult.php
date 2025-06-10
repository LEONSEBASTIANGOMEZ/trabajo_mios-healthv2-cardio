<?php

namespace App\View\Components\Appointment\Modality;

use Illuminate\View\Component;

class Teleconsult extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.appointment.modality.teleconsult');
    }
}
