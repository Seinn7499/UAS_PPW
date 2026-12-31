<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokumenController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dokumen');
    }

    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth');

Route::middleware('auth')->group(function () {

    // Admin dan pembaca bisa melihat dokumen
    Route::get('/dokumen', [DokumenController::class, 'index']);

    // Hanya admin yang bisa mengelola dokumen
    Route::middleware('role:admin')->group(function () {
        Route::get('/dokumen/create', [DokumenController::class, 'create']);
        Route::post('/dokumen', [DokumenController::class, 'store']);
        Route::get('/dokumen/{dokumen}/edit', [DokumenController::class, 'edit']);
        Route::put('/dokumen/{dokumen}', [DokumenController::class, 'update']);
        Route::delete('/dokumen/{dokumen}', [DokumenController::class, 'destroy']);
    });
});