<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\PreregistroController as AdminPreregistroController;
use App\Http\Controllers\Admin\ProspectoController;
use App\Http\Controllers\Admin\ProspectoHistorialController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\FacultadController;
use App\Http\Controllers\MassEmailController;
use App\Http\Controllers\PreregistroController;
use App\Http\Controllers\Admin\UsuariosController;

Route::resource('preregistros', PreregistroController::class)->only([
    'create', 'store'
]);

Route::get('/mass-email', [MassEmailController::class, 'index'])->name('mass_email.index');
Route::post('/mass-email', [MassEmailController::class, 'store'])->name('mass_email.store');

// Gestión administrativa
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
    // Preregistros
    Route::get('/preregistros', [AdminPreregistroController::class, 'index'])->name('preregistros.index');
    Route::post('/preregistros/enviar', [AdminPreregistroController::class, 'enviarCorreos'])->name('preregistros.enviar');

    // Prospectos
    Route::get('/prospectos', [ProspectoController::class, 'index'])->name('prospectos.index');
    Route::get('/prospectos/{id}/editar', [ProspectoController::class, 'edit'])->name('prospectos.edit');
    Route::put('/prospectos/{id}/perdido', [ProspectoController::class, 'marcarperdido'])->name('prospectos.perdido');
    Route::put('/prospectos/{id}/estado', [ProspectoController::class, 'actualizarEstadoSeguimiento'])->name('prospectos.actualizarEstadoSeguimiento');
    Route::put('/prospectos/{id}/update', [ProspectoController::class, 'update'])->name('prospectos.update');

    // usuarios
    Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuariosController::class, 'create'])->name('usuarios.create');
    Route::get('/usuarios/{id}/editar', [UsuariosController::class, 'edit'])->name('usuarios.edit');
    Route::post('/usuarios', [UsuariosController::class, 'store'])->name('usuarios.store');
    Route::put('/usuarios/{id}', [UsuariosController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [UsuariosController::class, 'destroy'])->name('usuarios.destroy');


    // Historial de Prospectos
    Route::post('prospectos/{prospecto}/historial', [ProspectoHistorialController::class, 'store'])->name('prospectos.historial.store');
    Route::get('prospectos/{prospecto}', [ProspectoController::class, 'show'])->name('prospectos.show');
});

Route::middleware(['auth', 'role:coordinacion'])
    ->prefix('coordinacion')
    ->name('coordinacion.')
    ->group(function () {
        
        
    })

Route::get('/confirmar/{token}', [AdminPreregistroController::class, 'confirmarCorreo'])->name('confirmar.correo');

Route::resource('facultades', FacultadController::class);
Route::resource('carreras', CarreraController::class);

// Rutas específicas para la gestión de carreras
Route::get('/carreras', [CarreraController::class, 'index'])->name('carreras.index');
Route::get('/carreras/crear', [CarreraController::class, 'create'])->name('carreras.create');
Route::post('/carreras', [CarreraController::class, 'store'])->name('carreras.store');
Route::get('/carreras/{id}/editar', [CarreraController::class, 'edit'])->name('carreras.edit');
Route::put('/carreras/{id}', [CarreraController::class, 'update'])->name('carreras.update');
Route::delete('/carreras/{id}', [CarreraController::class, 'destroy'])->name('carreras.destroy');

// Acceder al archivo JSON de estudiantes
Route::get('/estudiantes-json', function () {
    $path = storage_path('app/estudiantes.json');

    if (!file_exists($path)) {
        abort(404, "Archivo no encontrado");
    }

    $data = json_decode(file_get_contents($path), true);

    return response()->json($data);
});

// Manejar información de estudiantes en la base de datos
Route::get('/estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');
Route::get('/estudiantes/importar-json', [EstudianteController::class, 'importarDesdeJson'])->name('estudiantes.importar.json');
Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])->name('estudiantes.show');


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
