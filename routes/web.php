<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MassEmailController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\PreregistroController;

Route::get('/preregistros/create', [PreregistroController::class, 'create'])->name('preregistros.create');
Route::post('/preregistros', [PreregistroController::class, 'store'])->name('preregistros.store');

Route::get('/mass-email', [MassEmailController::class, 'index'])->name('mass_email.index');
Route::post('/mass-email', [MassEmailController::class, 'store'])->name('mass_email.store');

Route::get('/', function () {
    return view('welcome');
});

Route::resource('facultades', FacultadController::class);
Route::resource('carreras', CarreraController::class);
Route::resource('preregistros', PreregistroController::class);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
