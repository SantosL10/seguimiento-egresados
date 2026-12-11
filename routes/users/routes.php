<?php

use App\Http\Controllers\Admin\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'rol:administrador'])
    ->prefix('panel')
    ->name('admin.')
    ->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'mostrar'])->name('usuarios.index');
        Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.store');
        Route::put('/usuarios/{id}', [UsuarioController::class, 'actualizar'])->name('usuarios.update');
        Route::patch('/usuarios/{id}/estado', [UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
    });