<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\OwnerController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\ItemCatalogoController;
use App\Http\Controllers\Api\AppointmentController;

// Login.
Route::post('/login', [AuthController::class, 'login']);

// Rotas protegidas por autenticação.
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD de proprietários.
    Route::apiResource('owners', OwnerController::class)
        ->names('api.owners');

    // CRUD de veículos.
    Route::apiResource('vehicles', VehicleController::class)
        ->names('api.vehicles');

    // CRUD do catálogo de produtos e serviços.
    Route::apiResource('itens-catalogo', ItemCatalogoController::class)
        ->parameters(['itens-catalogo' => 'itemCatalogo'])
        ->names('api.itens-catalogo');

    // CRUD de agendamentos.
    Route::apiResource('appointments', AppointmentController::class)
        ->names('api.appointments');
});
