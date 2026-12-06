<?php

use App\Http\Controllers\Admin\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::prefix('panel')->name('admin.')->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'mostrar'])->name('usuarios.index');
});