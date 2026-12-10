<?php

use App\Http\Controllers\Api\MobileAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('mobile')->name('api.mobile.')->group(function () {
    Route::post('/register', [MobileAuthController::class, 'register'])->middleware('throttle:6,1')->name('register');
    Route::post('/login', [MobileAuthController::class, 'login'])->middleware('throttle:6,1')->name('login');
    Route::post('/refresh', [MobileAuthController::class, 'refresh'])->middleware('throttle:10,1')->name('refresh');
    Route::post('/logout', [MobileAuthController::class, 'logout'])->name('logout');
    Route::middleware('mobile.jwt')->get('/me', [MobileAuthController::class, 'me'])->name('me');
});
