<?php

use App\Http\Controllers\Capture\CapturaController;
use Illuminate\Support\Facades\Route;

Route::prefix('encuesta')->name('encuesta.')->group(function () {
    Route::get('/', [CapturaController::class, 'index'])->name('index');
});