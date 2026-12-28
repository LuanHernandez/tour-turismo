<?php

use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\Auth\FirstAccessController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\VehicleController;
use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/', 'login')->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::get('/primeiro-acesso', [FirstAccessController::class, 'edit'])
        ->name('password.edit');

    Route::post('/primeiro-acesso', [FirstAccessController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');

  Route::middleware(EnsurePasswordChanged::class)->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::resource('vehicles', VehicleController::class)
        ->except(['show']);

    Route::get('/drivers/{driver}/photo', [DriverController::class, 'photo'])->name('drivers.photo');
    Route::patch('/drivers/{driver}/photo', [DriverController::class, 'updatePhoto'])->name('drivers.photo.update');
    Route::resource('drivers', DriverController::class)
        ->except(['show']);

    Route::resource('users', UserController::class)
        ->except(['show']);

    Route::patch('/users/{user}/block', [UserController::class, 'block'])
        ->name('users.block');
    Route::patch('/users/{user}/unblock', [UserController::class, 'unblock'])
        ->name('users.unblock');
        
        Route::resource('trips', TripController::class)
    ->except(['show']);
});

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
