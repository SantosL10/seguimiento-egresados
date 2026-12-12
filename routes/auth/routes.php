<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
    Route::post('/login', [LoginController::class, 'iniciarSesion'])->name('login.store');

    Route::get('/olvide-contrasena', [ForgotPasswordController::class, 'mostrar'])->name('password.request');
    Route::post('/olvide-contrasena', [ForgotPasswordController::class, 'enviarCodigo'])->name('password.email');

    Route::get('/restablecer-contrasena', [ForgotPasswordController::class, 'mostrarRestablecer'])->name('password.reset');
    Route::post('/restablecer-contrasena', [ForgotPasswordController::class, 'actualizarContrasena'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'cerrarSesion'])
    ->name('logout');