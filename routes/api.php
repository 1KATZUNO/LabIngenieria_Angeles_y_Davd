<?php

use App\Http\Controllers\AnimalRegistroController;
use App\Http\Controllers\EstimacionController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

/*
|---------------------------------------------------------------------------
| API Routes - BovWeight CR (Lab Diagnostico y Reparacion SOLID)
|---------------------------------------------------------------------------
| Ruta                                              | Principio SOLID
|---------------------------------------------------+-----------------
|  POST /api/animales                               | SRP
|  GET  /api/reportes/tipos                         | OCP
|  GET  /api/reportes/{tipo}/rancho/{ranchoId}      | OCP
|  POST /api/estimaciones                           | DIP
*/

Route::post('/animales', [AnimalRegistroController::class, 'store']);

Route::get('/reportes/tipos', [ReporteController::class, 'tiposDisponibles']);
Route::get('/reportes/{tipo}/rancho/{ranchoId}', [ReporteController::class, 'generar'])
    ->whereNumber('ranchoId');

Route::post('/estimaciones', [EstimacionController::class, 'estimar']);
