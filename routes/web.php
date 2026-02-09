<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Short URL routes
    Route::middleware('auth')->group(function () {
        Route::get('/short-urls', [ShortUrlController::class, 'index']);
        Route::post('/short-urls', [ShortUrlController::class, 'store']);
        Route::get('/s/{code}', [ShortUrlController::class, 'resolve']);
    });
});

// MUST be last
require __DIR__ . '/auth.php';