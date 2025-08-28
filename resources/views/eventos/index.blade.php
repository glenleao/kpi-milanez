@extends('eventos.template.layout')
@section('title', 'Dashboard')
@section('content')

<div class="col-md-4">
                <a href="{{route('eventos.comercial1')}}"><div class="card card-shadow border-light mb-2 text-center py-1">
                    <div class="p-2"><img class="img-fluid " src="{{ asset('src/img/dash-img.jpg') }}"></div>
                    <h3 class="mb-0">Dashboard Comercial 01</h3>
                    <h3>Mármore e Granito</h3> 
                </div></a>
            </div>

             <div class="col-md-4">
                <a href="comercial-02.html"><div class="card card-shadow border-light mb-2 text-center py-1">
                    <div class="p-2"><img class="img-fluid " src="{{ asset('src/img/dash-img.jpg') }}"></div>
                    <h3 class="mb-0">Dashboard Comercial 02</h3>
                    <h3>Modal Expo e Mec Show</h3> 
                </div></a>
            </div>

             <div class="col-md-4">
                <a href="{{route('eventos.marmomacbrasil') }}"><div class="card card-shadow border-light mb-2 text-center py-1">
                    <div class="p-2"><img class="img-fluid " src="{{ asset('src/img/dash-img.jpg') }}"></div>
                    <h3 class="mb-0">Dashboard Comercial 03</h3>
                    <h3>Wine South America</h3> 
                </div></a>
            </div>

            <!-- eventos separados -->

            <div class="container-fluid py-4">
                <div class="row justify-content-center">
                    <div class="col-md-2  text-center p-3 ">
                        <a title="Marmomac Brasil" href="{{route('eventos.marmomacbrasil') }}">
                            <div class="card card-shadow border-light p-2 mb-2">
                                <img src="{{ asset('src/img/marm_logo.png') }}">
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2  text-center p-3 ">
                        <a title="Mec Show" href="{{route('eventos.mecshow')}}">
                            <div class="card card-shadow border-light p-2 mb-2">
                                <img src="{{ asset('src/img/mec_logo.png') }}">
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2  text-center p-3 ">
                        <a title="Modal Expo" href="{{route('eventos.modalexpo')}}">
                            <div class="card card-shadow border-light p-2 mb-2">
                                <img src="{{ asset('src/img/mod_logo.png') }}">
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2  text-center p-3 ">
                        <a title="Cachoeiro Stone Fair" href="{{route('eventos.cachoeiro')}}">
                            <div class="card card-shadow border-light p-2 mb-2">
                                <img src="{{ asset('src/img/cach_logo.png') }}">
                            </div>
                        </a>
                    </div>
                    <div class="col-md-2  text-center p-3 ">
                        <a title="Wine South America" href="{{route('eventos.winesa')}}">
                            <div class="card card-shadow border-light p-2 mb-2">
                                <img src="{{ asset('src/img/win_logo.png') }}">
                            </div>
                        </a>
                    </div>
                </div>
            </div>


@endsection