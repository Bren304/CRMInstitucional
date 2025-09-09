<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\EstadoController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\CarreraController;

Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::post('/roles', [RolController::class, 'store'])->name('roles.store');
Route::post('/estados', [EstadoController::class, 'store'])->name('estados.store');
Route::post('/facultades', [FacultadController::class, 'store'])->name('facultades.store');
Route::post('/carreras', [CarreraController::class, 'store'])->name('carreras.store');

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
