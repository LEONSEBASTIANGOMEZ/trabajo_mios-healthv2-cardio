<?php

namespace App\Managers;

use App\Services\ServinteService;

class PendingSchedulesManager 
{
    private $servinteService;

    public function __construct(ServinteService $servinteService)
    {
        $this->servinteService = $servinteService;
    }


    /*

    {
  "codigoMedico": "CE066",
  "codigoEspecialidad": "020",
  "fechaInicial": "2025-04-30",
  "fechaFinal": "2025-05-30",
  "codigoSede": "01"
}

    */
    public function syncDoctorSchedules($doctor_data)
    {
        $servinteSchedules = $this->servinteService->getServinteSchedules($doctor_data);

        foreach($servinteSchedules as $servSchedule){
            
        }


        
        // recibir el codigo del doctor con ese codigo se realiza la 
        //consulta en servinte las agendas de ese doctor 
        // y se va revisar que vebgan en null en un for para re

    }
}