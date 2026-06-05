<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GenereController;
use App\Http\Controllers\Api\BookController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (No requieren Token)
|--------------------------------------------------------------------------
*/
// Ruta para el Login
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Token de Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Obtener todos los géneros para los botones de filtros
    Route::get('/generes', [GenereController::class, 'index']);

    // Obtener los libros activos (y aplicar filtros opcionales)
    Route::get('/books', [BookController::class, 'index']);

    // Ver el detalle de un libro específico por su ID
    Route::get('/books/{id}', [BookController::class, 'show']);

    // Guardar los cambios del formulario de edición (Método PUT)
    Route::put('/books/{id}', [BookController::class, 'update']);

});
