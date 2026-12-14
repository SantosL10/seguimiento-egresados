<?php

use App\Http\Controllers\Admin\EgresadoController;
use Illuminate\Support\Facades\Route;

Route::middleware(['rol:administrador,usuario_estandar'])
    ->prefix('panel')
    ->name('admin.')
    ->group(function () {
        Route::get('/egresados', [EgresadoController::class, 'mostrar'])->name('egresados.index');
        Route::post('/egresados', [EgresadoController::class, 'guardar'])->name('egresados.store');
        Route::put('/egresados/{id}', [EgresadoController::class, 'actualizar'])
            ->whereNumber('id')->name('egresados.update');
        Route::patch('/egresados/{id}/verificacion', [EgresadoController::class, 'cambiarVerificacion'])
            ->whereNumber('id')->name('egresados.verificacion');
    });