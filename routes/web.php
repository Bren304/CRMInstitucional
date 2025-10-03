<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MassEmailController;

Route::get('/mass-email', [MassEmailController::class, 'index'])->name('mass_email.index');
Route::post('/mass-email', [MassEmailController::class, 'store'])->name('mass_email.store');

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
