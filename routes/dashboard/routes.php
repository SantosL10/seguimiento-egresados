<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['rol:administrador,usuario_estandar'])
    ->prefix('panel')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'mostrar'])->name('dashboard');
    });