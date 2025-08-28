<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateNewsRequest;
use App\Models\News;
use Illuminate\Http\Request;

class DashController extends Controller
{

    public function index()
    {
        return view('dash.eventos.index');
    }

    public function marmomacbrasil()
    {
        return view('dash.eventos.marmomacbrasil');
    }

    public function cachoeiro()
    {
        return view('dash.eventos.cachoeiro');
    }

    public function mecshow()
    {
        return view('dash.eventos.mecshow');
    }

    public function modalexpo()
    {
        return view('dash.eventos.modalexpo');
    }

    public function winesa()
    {
        return view('dash.eventos.winesa');
    }

    // public function comercial1()
    // {
    //     return view('dash.eventos.comercial1');
    // }
    
}
