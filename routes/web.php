<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JournalController;
use App\Http\Controllers\Admin\InsomniaReportController;
use App\Http\Controllers\Admin\UserDataController;

// Landing / start page (sesuai mockup: tombol Masuk / Daftar)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }

    return view('auth.start');
})->name('start');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendReset'])->name('forgot.submit');

    Route::get('/reset-password', [AuthController::class, 'showResetForm'])->name('reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.submit');

});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [UserDataController::class, 'index'])->name('admin.users');

    // Jurnal tidur: daily/weekly/monthly via query ?period=daily|weekly|monthly
    Route::get('/journal', [JournalController::class, 'index'])->name('admin.journal');

    // Report insomnia: daily/weekly/monthly via query
    Route::get('/report-insomnia', [InsomniaReportController::class, 'index'])->name('admin.insomnia');
});
