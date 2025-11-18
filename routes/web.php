<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonajesController;

Route::get('/', [PersonajesController::class, 'index']) -> name ('index.personajes');

Route::get('/personaje/{id}', [PersonajesController::class, 'InformacionDetallada']) -> name ('informacion.personajes');

Route::get('/personaje/{id}/episodios', [PersonajesController::class, 'Episodios']) -> name ('episodios.personaje');
