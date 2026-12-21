<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProducteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/hola', function () {
    return 'Hola, PixelStock!';
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::get('/productes', [App\Http\Controllers\ProducteController::class, 'index'])->name('productes.index');


// Ruta per a taula PRODUCTES, pero especificament per a poder trobar els productes depenent la seva PLATAFORMA.
Route::get('/productes/plataforma/{plataforma}', [App\Http\Controllers\ProducteController::class, 'perPlataforma'])->name('productes.index');

// Ruta per a taula CATEGORIES
Route::get('/productes/categoria/{categoria}', [App\Http\Controllers\ProducteController::class, 'perCategoria'])->name('productes.index');

Route::middleware('auth')->group(function () {
    Route::get('/productes', [ProducteController::class, 'index'])->name('productes.index');
    Route::get('/categories', [CategoriaController::class, 'index'])->name('categories.index');
});
