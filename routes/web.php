<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/equipment');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('/api/equipment', [EquipmentController::class, 'data'])->name('api.equipment');

    // Semua aksi ubah data hanya untuk admin
    Route::resource('equipment', EquipmentController::class)
        ->except('index', 'show')
        ->middleware('can:manage-equipment');
});
