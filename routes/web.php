<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaDAController;

Route::get('/', function () {
    return redirect()->route('categorias.index');
});

Route::resource('categorias', CategoriaDAController::class);
