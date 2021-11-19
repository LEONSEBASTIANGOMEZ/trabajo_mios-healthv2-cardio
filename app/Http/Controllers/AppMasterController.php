<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppMasterController extends Controller
{
    /**
     * Ingreso a HEALTH
     * @author Hector Huertas
     * @todo 22 de abril 2021
     * @param  string  $value
     * @return string
     */
    public function inicio()
    {
        return 'WELCOME TO HEALTH';
    }
}
