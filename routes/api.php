<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;

// API sederhana untuk demonstrasi JWT (HS256, expire 30 menit)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthApiController::class, 'register']);
    Route::post('/login', [AuthApiController::class, 'login']);
});

Route::middleware('jwt')->get('/me', [AuthApiController::class, 'me']);
