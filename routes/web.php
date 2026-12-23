<?php

use App\Http\Controllers\Auth\FirstAccessController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'login')->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/primeiro-acesso', [FirstAccessController::class, 'edit'])
        ->name('password.edit');

    Route::post('/primeiro-acesso', [FirstAccessController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->must_change_password) {
            return redirect()->route('password.edit');
        }

        return 'Painel administrativo';
    })->name('dashboard');
});