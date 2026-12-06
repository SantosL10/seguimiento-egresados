<?php

use App\Http\Controllers\Admin\EgresadoController;
use Illuminate\Support\Facades\Route;

Route::prefix('panel')->name('admin.')->group(function () {
    Route::get('/egresados', [EgresadoController::class, 'mostrar'])->name('egresados.index');
});