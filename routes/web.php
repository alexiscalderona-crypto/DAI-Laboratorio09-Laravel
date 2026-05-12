<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\TiendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

Route::get('/tienda', [TiendaController::class, 'index']);

Route::get('/tienda/create', [TiendaController::class, 'create']);

Route::get('/tienda/{post}', [TiendaController::class, 'show']);


Route::get('/', function () {
    return "Bienvenidos alumnos de Tecsup";
});

Route::get('/demo', function () {
    return "Aquí se muestra el contenido de Demo";
});

Route::get('/tienda', function () {
    return "Aquí se muestra el contenido de Tienda";
});

Route::get('/tienda/create', function () {
    return "Aquí se muestra el entorno de la creación de la Tienda";
});

// Ruta con un parámetro
Route::get('/tienda/{post}', function ($post) {
    return "Aquí se muestra todo el contenido de {$post}";
});

// Ruta con dos parámetros
Route::get('/contenido/{post}/{categoria}', function ($post, $categoria) {
    return "Aquí se muestra todo el contenido de {$post} de la categoría {$categoria}";
});

// Ruta con parámetro opcional
Route::get('/lista/{post}/{categoria?}', function ($post, $categoria = 'hogar') {
    return "Aquí se muestra todo el contenido de {$post} de la categoría {$categoria}";
});