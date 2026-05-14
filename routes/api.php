<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JuegosController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PlataformaController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
//recientes
Route::get('/juegos/recents', [JuegosController::class, 'recents']);

// Llistar tots
Route::get('/juegos', [JuegosController::class, 'index']);

// Obtenir-ne un de sol
Route::get('/juegos/{id}', [JuegosController::class, 'show']);

// Crear-ne un de nou
Route::post('/juegos', [JuegosController::class, 'store']);

// Actualitzar un existent
Route::put('/juegos/{id}', [JuegosController::class, 'update']);

// Eliminar un registre
Route::delete('/juegos/{id}', [JuegosController::class, 'destroy']);

Route::patch('/juegos/{id}/assignar-empresa', [JuegosController::class, 'assignarEmpresa']);

####
Route::get('/plataformas', [PlataformaController::class, 'index']);

// Obtenir-ne un de sol
Route::get('/plataforma/{id}', [PlataformaController::class, 'show']);

// Crear-ne un de nou
Route::post('/newPlataforma', [PlataformaController::class, 'store']);

// Actualitzar un existent
Route::put('/update_plataforma/{id}', [PlataformaController::class, 'update']);

// Eliminar un registre
Route::delete('/plataforma/{id}', [PlataformaController::class, 'destroy']);

//Añadir Cataegorias al Juego
Route::post('juegos/{id}/plataforma', [JuegosController::class, 'assignarPlataforma']);
