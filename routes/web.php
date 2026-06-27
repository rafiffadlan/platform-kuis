<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/kuis', [LandingController::class, 'kuis'])->name('kuis.index');
Route::get('/kuis/{kuis}', [LandingController::class, 'detail'])->name('kuis.detail');

// Auth
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Admin Routes (dengan middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Tambahkan routes untuk CRUD nanti
    // Route::resource('/kuis', KuisController::class);
});