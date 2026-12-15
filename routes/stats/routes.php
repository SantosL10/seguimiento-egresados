<?php

use App\Http\Controllers\Admin\EstadisticaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['rol:administrador,usuario_estandar'])
    ->prefix('panel')
    ->name('admin.')
    ->group(function () {
        Route::get('/estadisticas', [EstadisticaController::class, 'index'])
            ->name('estadisticas.index');
        Route::get('/estadisticas/exportar', [EstadisticaController::class, 'exportar'])
            ->name('estadisticas.exportar');
    });