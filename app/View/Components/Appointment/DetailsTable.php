<?php

namespace App\View\Components\Appointment;

use Illuminate\View\Component;

class DetailsTable extends Component
{
    public $appointments;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($appointments)
    {
        $this->appointments = $appointments;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.appointment.details-table');
    }
}
