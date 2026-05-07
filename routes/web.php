<?php

use App\Http\Controllers\ActividadController;
use App\Http\Controllers\MateriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('materias.index');
});

Route::resource('materias', MateriaController::class);

Route::resource('materias.actividades', ActividadController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->parameter('actividades', 'actividad');