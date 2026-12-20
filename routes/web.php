<?php

use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'admin.dashboard' : 'admin.login');
})->name('home');

Route::get('/admin/auth', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/auth', [AdminAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

Route::view('/admin/dashboard', 'admin.dashboard')
    ->middleware('auth')
    ->name('admin.dashboard');
