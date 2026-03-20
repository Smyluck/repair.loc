<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequestController;
use App\UserRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLoginForm']);

Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => 'auth'], function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware('role:'.UserRole::Dispatcher->value)->group(function () {
            Route::get('/requests', [RequestController::class, 'index'])->name('dashboard.requests.index');
            Route::get('/requests/create', [RequestController::class, 'create'])->name('dashboard.requests.create');
            Route::post('/requests', [RequestController::class, 'store'])->name('dashboard.requests.store');
        });

        Route::middleware('role:'.UserRole::Master->value)->group(function () {
            Route::get('/requests/my', [RequestController::class, 'my'])->name('dashboard.requests.my');
            Route::put('/requests/{request}/take', [RequestController::class, 'take'])->name('dashboard.requests.take');
            Route::put('/requests/{request}/complete', [RequestController::class, 'complete'])->name('dashboard.requests.complete');
        });

        Route::get('/requests/{request}/edit', [RequestController::class, 'edit'])->name('dashboard.requests.edit');
        Route::put('/requests/{request}', [RequestController::class, 'update'])->name('dashboard.requests.update');
    });
});
