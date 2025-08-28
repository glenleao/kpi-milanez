<?php

use App\Http\Controllers\EventoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/cachoeiro', [EventoController::class, 'cachoeiro'])->name('eventos.cachoeiro');
Route::get('/marmomacbrasil', [EventoController::class, 'marmomacbrasil'])->name('eventos.marmomacbrasil');
Route::get('/mecshow', [EventoController::class, 'mecshow'])->name('eventos.mecshow');
Route::get('/modalexpo', [EventoController::class, 'modalexpo'])->name('eventos.modalexpo');
Route::get('/winesa', [EventoController::class, 'winesa'])->name('eventos.winesa');
Route::get('/comercial01', [EventoController::class, 'comercial1'])->name('eventos.comercial1');

