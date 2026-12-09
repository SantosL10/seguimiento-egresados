<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

require __DIR__ . '/auth/routes.php';
require __DIR__ . '/dashboard/routes.php';
require __DIR__ . '/users/routes.php';
require __DIR__ . '/graduates/routes.php';
require __DIR__ . '/stats/routes.php';
require __DIR__ . '/capture/routes.php';