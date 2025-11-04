<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\PreregistroController;
use App\Models\Carrera;

Route::get('/carreras/facultad/{id}', function ($id) {
    return Carrera::where('facultad_id', $id)->get(['SNIES', 'nombre']);
});

Route::apiResource('facultades', FacultadController::class);
Route::apiResource('carreras', CarreraController::class);
Route::apiResource('preregistros', PreregistroController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
