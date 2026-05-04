<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanGangguanController;
use App\Http\Controllers\MonitoringSistemController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\UpdateStatusController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('login', [AuthController::class, 'login'])->middleware('guest');
Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::resource('pekerjaans', PekerjaanController::class);
    Route::resource('laporan-gangguans', LaporanGangguanController::class);
    Route::resource('update-statuses', UpdateStatusController::class);
    Route::resource('monitoring-sistems', MonitoringSistemController::class);
    Route::resource('users', UserController::class);
});

