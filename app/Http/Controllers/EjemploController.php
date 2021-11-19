<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class EjemploController extends Controller
{
    public function index($ejemplo)
    {
        return $ejemplo;
    }
}
