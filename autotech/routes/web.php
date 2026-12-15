<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemCatalogoController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\OwnerWebController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::resource('catalogo', ItemCatalogoController::class)
    ->parameters(['catalogo' => 'itemCatalogo']);

Route::resource('vehicles', VehicleController::class);

Route::resource('appointments', AppointmentController::class);

Route::resource('owners', OwnerWebController::class);
