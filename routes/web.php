<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MassEmailController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\PreregistroController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\PreregistroController as AdminPreregistroController;
use App\Http\Controllers\Admin\ProspectoController;

Route::resource('preregistros', PreregistroController::class)->only([
    'create', 'store'
]);

Route::get('/mass-email', [MassEmailController::class, 'index'])->name('mass_email.index');
Route::post('/mass-email', [MassEmailController::class, 'store'])->name('mass_email.store');

Route::prefix('admin')->name('admin.')->group(function () {
    //Preregistros
    Route::get('/preregistros', [AdminPreregistroController::class, 'index'])->name('preregistros.index');
    Route::post('/preregistros/enviar', [AdminPreregistroController::class, 'enviarCorreos'])->name('preregistros.enviar');
    //Prospectos
    Route::get('/prospectos', [ProspectoController::class, 'index'])->name('prospectos.index');
    Route::put('/prospectos/{id}/estado', [ProspectoController::class, 'actualizarEstado'])->name('prospectos.actualizarEstado');
});

Route::get('/confirmar/{token}', [AdminPreregistroController::class, 'confirmarCorreo'])->name('confirmar.correo');

Route::resource('facultades', FacultadController::class);
Route::resource('carreras', CarreraController::class);

// Rutas específicas para la gestión de carreras
Route::get('/carreras', [CarreraController::class, 'index'])->name('carreras.index');
Route::get('/carreras/crear', [CarreraController::class, 'create'])->name('carreras.create');
Route::post('/carreras', [CarreraController::class, 'store'])->name('carreras.store');
Route::get('/carreras/{id}/editar', [CarreraController::class, 'edit'])->name('carreras.update');
Route::put('/carreras/{id}', [CarreraController::class, 'update'])->name('carreras.update');
Route::delete('/carreras/{id}', [CarreraController::class, 'destroy'])->name('carreras.destroy');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});
