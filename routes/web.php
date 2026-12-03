<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
Route::get('/olvide-contrasena', [ForgotPasswordController::class, 'mostrar'])->name('password.request');