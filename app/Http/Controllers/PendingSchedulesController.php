<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PendingSchedulesController extends Controller
{
    //
    public function index(){
        //Consultar todos los registros no gestionados de pending_schedules
        //Y retornarlos
    }

    public function validateAvaliableSchedules(){
        //Consumir endpoint de servinte enviando como fecha inicial y final el día actual, por doctor y espcialidad
        //consultar agendas de soul para comparar con las de servinte
        //Comparar con la fecha de la agenda ingresada y otros datos como la especialidad y el procedimiento
        //Si la agenda ingresada coincide con alguna obtenida de servinte procede a modificar doctor_schedules
        //Si ya existe la agenda en soul se actualiza con la información de servinte
        //Si no existe, se crea un registro en la tabla pendingSchedules para ser homologada por backoffice
        //Y retorna un mensaje de error
    }

    }
}
