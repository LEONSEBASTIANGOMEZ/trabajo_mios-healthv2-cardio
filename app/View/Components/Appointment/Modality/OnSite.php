<?php

namespace App\View\Components\Appointment\Modality;

use Illuminate\View\Component;

class OnSite extends Component
{
    public $consultingRoom;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($consultingRoom)
    {
        $this->consultingRoom = $consultingRoom;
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
