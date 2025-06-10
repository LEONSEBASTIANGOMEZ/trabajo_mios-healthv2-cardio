<?php

namespace App\View\Components\Appointment\Modality;

use Illuminate\View\Component;

class OnSite extends Component
{
    public $ubicacion;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($ubicacion)
    {
        $this->ubicacion = $ubicacion;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.appointment.modality.on-site');
    }
}
