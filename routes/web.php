<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas AJAX para páginas
Route::get('/ajax/page1', [HomeController::class, 'page1'])->name('ajax.page1');
Route::get('/ajax/page2', [HomeController::class, 'page2'])->name('ajax.page2');
Route::get('/ajax/page3', [HomeController::class, 'page3'])->name('ajax.page3');
Route::get('/ajax/page4', [HomeController::class, 'page4'])->name('ajax.page4');
Route::get('/ajax/page5', [HomeController::class, 'page5'])->name('ajax.page5');
Route::get('/ajax/page6', [HomeController::class, 'page6'])->name('ajax.page6');

// Rutas para productos
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/api/productos', [ProductoController::class, 'api'])->name('productos.api');