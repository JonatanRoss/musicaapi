<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;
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
    Route::prefix('cantante')->controller(CantanteController::class)->group(function () {
        Route::get('/index', 'index');
        Route::get('/show/{id}', 'show')->whereNumber('id');
        Route::post('/create', 'store');
        Route::put('/update/{id}', 'update')->whereNumber('id');
        Route::patch('/update/{id}', 'update')->whereNumber('id');
        Route::patch('/estado/{id}', 'cambiarEstado')->whereNumber('id');
        Route::delete('/delete/{id}', 'destroy')->whereNumber('id');
        Route::get('/{id}/canciones', 'canciones')->whereNumber('id');
    });

    Route::prefix('cancion')->controller(CancionController::class)->group(function () {
        Route::get('/index', 'index');
        Route::get('/show/{id}', 'show')->whereNumber('id');
        Route::post('/create', 'store');
        Route::put('/update/{id}', 'update')->whereNumber('id');
        Route::patch('/update/{id}', 'update')->whereNumber('id');
        Route::patch('/estado/{id}', 'cambiarEstado')->whereNumber('id');
        Route::delete('/delete/{id}', 'destroy')->whereNumber('id');
    });

    Route::get('/canciones/obtener-duracion/{orden}', [CancionController::class, 'porDuracion'])
        ->whereIn('orden', ['asc', 'desc']);
});
