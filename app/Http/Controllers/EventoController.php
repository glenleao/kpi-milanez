<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventoController extends Controller
{
    //
    public function index()
    {
        return view('eventos.index');
    }

    public function marmomacbrasil()
    {
        return view('eventos.marmomacbrasil');
    }

    public function cachoeiro()
    {
        return view('eventos.cachoeiro');
    }

    public function mecshow()
    {
        return view('eventos.mecshow');
    }

    public function modalexpo()
    {
        return view('eventos.modalexpo');
    }

    public function winesa()
    {
        return view('eventos.winesa');
    }

    public function comercial1()
    {
        return view('eventos.comercial1');
    }
}
