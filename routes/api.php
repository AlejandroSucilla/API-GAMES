<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JuegosController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PersonajeController;
use App\Http\Controllers\Api\PlataformaController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/personajes', [PersonajeController::class, 'index']);
Route::get('/personaje/{id}', [PersonajeController::class, 'show']);
Route::post('/storepersonaje', [PersonajeController::class, 'store']);
Route::put('/updatepersonaje/{id}', [PersonajeController::class, 'update']);
Route::delete('/deletepersonaje/{id}', [PersonajeController::class, 'destroy']);
