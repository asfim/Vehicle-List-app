<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VehicleController::class , 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class , 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class , 'register']);
    Route::get('/login', [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class , 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class , 'logout'])->name('logout');
    Route::get('/dashboard', function () {
            return view('dashboard');
        }
        )->name('dashboard');

        Route::resource('vehicles', VehicleController::class)->except(['index']);

        Route::post('/vehicles/{vehicle}/favorite', [FavoriteController::class , 'toggle'])->name('favorites.toggle');
        Route::get('/favorites', [FavoriteController::class , 'index'])->name('favorites.index');

        Route::get('/messages', [MessageController::class , 'index'])->name('messages.index');
        Route::post('/vehicles/{vehicle}/message', [MessageController::class , 'store'])->name('messages.store');    });

Route::get('/vehicles', [VehicleController::class , 'index'])->name('vehicles.index');
Route::get('/vehicles/{vehicle}', [VehicleController::class , 'show'])->name('vehicles.show');
