<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OwnerController;

// Rota para consultar o usuário autenticado.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rotas para o cadastro de proprietários.
Route::apiResource('owners', OwnerController::class);