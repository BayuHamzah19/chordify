<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SongAdminController;

// ===================
// ROUTE UNTUK USER
// ===================
Route::get('/', [SongController::class, 'index'])->name('user.dashboard');
Route::get('/song/{id}', [SongController::class, 'show'])->name('song.show');

// ===================
// ROUTE UNTUK ADMIN
// ===================
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('/songs', SongAdminController::class);
});
