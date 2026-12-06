<?php

use App\Http\Controllers\Admin\EstadisticaController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/estadisticas', [EstadisticaController::class, 'index'])
        ->name('estadisticas.index');
});