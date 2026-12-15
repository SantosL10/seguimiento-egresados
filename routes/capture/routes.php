<?php

use App\Http\Controllers\Capture\CapturaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['rol:jefe_carrera'])
    ->prefix('encuesta')
    ->name('encuesta.')
    ->group(function () {
        Route::get('/', [CapturaController::class, 'index'])->name('index');
        Route::post('/', [CapturaController::class, 'guardar'])->name('store');
    });