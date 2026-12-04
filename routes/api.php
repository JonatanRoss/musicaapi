<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::post('/registro', 'registro');
    Route::post('/login', 'login');

    Route::middleware('jwt')->group(function () {
        Route::get('/perfil', 'perfil');
        Route::post('/logout', 'logout');
    });
});

Route::middleware('jwt')->group(function () {
});
