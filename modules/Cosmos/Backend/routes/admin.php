<?php

use Cosmos\Backend\Infrastructure\Http\AuthenticateAdmin;
use Cosmos\Backend\UI\Http\Controllers\AuthController;
use Cosmos\Backend\UI\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::withoutMiddleware(AuthenticateAdmin::class)->group(function () {
    Route::get('login', [AuthController::class, 'show'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('home');
Route::get('dashboard', DashboardController::class)->middleware('acl:Cosmos_Backend::dashboard')->name('dashboard');
