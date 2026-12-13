<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::middleware('rol')->get('/', function () {
    $usuario = request()->user();
    $claveRol = DB::table('roles')
        ->where('id', $usuario->rol_id)
        ->value('clave');

    return match ($claveRol) {
        'jefe_carrera' => redirect()->route('encuesta.index'),
        default        => redirect()->route('admin.dashboard'),
    };
})->name('home');

require __DIR__ . '/auth/routes.php';
require __DIR__ . '/dashboard/routes.php';
require __DIR__ . '/graduates/routes.php';
require __DIR__ . '/stats/routes.php';
require __DIR__ . '/users/routes.php';
require __DIR__ . '/capture/routes.php';