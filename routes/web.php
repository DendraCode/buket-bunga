<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BouquetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [BouquetController::class, 'index'])->name('dashboard');
    Route::resource('bouquets', BouquetController::class)->except('index', 'show');
});
