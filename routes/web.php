<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Página completa de AJAX Avanzado (independiente)
Route::get('/ajax-avanzado', [HomeController::class, 'ajaxAvanzado'])->name('ajax.avanzado');

// Rutas AJAX para páginas
Route::get('/ajax/page1', [HomeController::class, 'page1'])->name('ajax.page1');
Route::get('/ajax/page2', [HomeController::class, 'page2'])->name('ajax.page2');
Route::get('/ajax/page3', [HomeController::class, 'page3'])->name('ajax.page3');
Route::get('/ajax/page4', [HomeController::class, 'page4'])->name('ajax.page4');
Route::get('/ajax/page5', [HomeController::class, 'page5'])->name('ajax.page5');
Route::get('/ajax/page6', [HomeController::class, 'page6'])->name('ajax.page6');
Route::get('/ajax/page7', [HomeController::class, 'page7'])->name('ajax.page7');
Route::get('/ajax/page8', [HomeController::class, 'page8'])->name('ajax.page8');
Route::get('/ajax/page9', [HomeController::class, 'page9'])->name('ajax.page9');
// Rutas POST para AJAX avanzado
Route::post('/ajax/page1', [HomeController::class, 'page1Post'])->name('ajax.page1.post');
Route::post('/ajax/page2', [HomeController::class, 'page2Post'])->name('ajax.page2.post');
Route::post('/ajax/page3', [HomeController::class, 'page3Post'])->name('ajax.page3.post');
Route::post('/ajax/page4', [HomeController::class, 'page4Post'])->name('ajax.page4.post');
Route::post('/ajax/page5', [HomeController::class, 'page5Post'])->name('ajax.page5.post');
Route::post('/ajax/page6', [HomeController::class, 'page6Post'])->name('ajax.page6.post');
Route::post('/ajax/page7', [HomeController::class, 'page7Post'])->name('ajax.page7.post');
Route::post('/ajax/page8', [HomeController::class, 'page8Post'])->name('ajax.page8.post');

// Rutas para formularios AJAX anidados (dentro de página 8)
Route::get('/ajax/formulario-get', [HomeController::class, 'formularioGet'])->name('ajax.formulario.get');
Route::post('/ajax/formulario-post', [HomeController::class, 'formularioPost'])->name('ajax.formulario.post');
Route::post('/ajax/formulario-interactivo', [HomeController::class, 'formularioInteractivo'])->name('ajax.formulario.interactivo');

// Rutas para productos
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/api/productos', [ProductoController::class, 'api'])->name('productos.api');