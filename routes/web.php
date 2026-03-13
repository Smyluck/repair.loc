<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RequestController;
use App\UserRole;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => 'auth'], function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::middleware('role:'.UserRole::Dispatcher->value)->group(function () {
            Route::get('/requests', [RequestController::class, 'index'])->name('dashboard.requests.index');
            Route::get('/requests/create', [RequestController::class, 'create'])->name('dashboard.requests.create');
            Route::post('/requests', [RequestController::class, 'store'])->name('dashboard.requests.store');
            Route::put('/requests/{request}', [RequestController::class, 'update'])->name('dashboard.requests.update');
        });

        Route::middleware('role:'.UserRole::Master->value)->group(function () {
            Route::get('/requests/my', [RequestController::class, 'my'])->name('dashboard.requests.my');
        });

        Route::get('/requests/{request}/edit', [RequestController::class, 'edit'])->name('dashboard.requests.edit');
    });
});
