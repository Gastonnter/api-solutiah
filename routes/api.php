<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\EmpleadoController;

Route::apiResource('sucursales', SucursalController::class);
Route::apiResource('empleados', EmpleadoController::class)->only([
    'index', 'store', 'update', 'destroy'
]);