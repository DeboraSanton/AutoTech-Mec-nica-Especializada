<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemCatalogoController;

Route::resource('catalogo', ItemCatalogoController::class)
    ->parameters(['catalogo' => 'itemCatalogo']);