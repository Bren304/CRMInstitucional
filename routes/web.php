<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MassEmailController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\PreregistroController;
use App\Http\Controllers\Admin\PreregistroController as AdminPreregistroController;
<<<<<<< HEAD
use App\Http\Controllers\Admin\ProspectoController;
=======
>>>>>>> Views

Route::resource('preregistros', PreregistroController::class)->only([
    'create', 'store'
]);

Route::get('/mass-email', [MassEmailController::class, 'index'])->name('mass_email.index');
Route::post('/mass-email', [MassEmailController::class, 'store'])->name('mass_email.store');

Route::prefix('admin')->name('admin.')->group(function () {
<<<<<<< HEAD
    //Preregistros
    Route::get('/preregistros', [AdminPreregistroController::class, 'index'])->name('preregistros.index');
    Route::post('/preregistros/enviar', [AdminPreregistroController::class, 'enviarCorreos'])->name('preregistros.enviar');
    //Prospectos
    Route::get('/prospectos', [ProspectoController::class, 'index'])->name('prospectos.index');
    Route::put('/prospectos/{id}/estado', [ProspectoController::class, 'actualizarEstado'])->name('prospectos.actualizarEstado');
=======
    Route::get('/preregistros', [AdminPreregistroController::class, 'index'])->name('preregistros.index');
    Route::post('/preregistros/enviar', [AdminPreregistroController::class, 'enviarCorreos'])->name('preregistros.enviar');
>>>>>>> Views
});

Route::get('/confirmar/{token}', [AdminPreregistroController::class, 'confirmarCorreo'])->name('confirmar.correo');

Route::resource('facultades', FacultadController::class);
Route::resource('carreras', CarreraController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
