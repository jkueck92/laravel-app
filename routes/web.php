<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified', 'permission:dashboard.manage'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified', 'permission:changes.manage'])->group(function () {
    Route::get('/changes', [App\Http\Controllers\ChangeController::class, 'index'])->name('changes.index');
    Route::get('/changes/create', [App\Http\Controllers\ChangeController::class, 'create'])->name('changes.create');
    Route::post('/changes', [App\Http\Controllers\ChangeController::class, 'store'])->name('changes.store');
});

Route::middleware(['auth', 'verified', 'permission:vehicles.manage'])->group(function () {
    Route::get('/vehicles', [App\Http\Controllers\VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [App\Http\Controllers\VehicleController::class, 'create'])->name('vehicles.create');
    Route::get('/vehicles/{id}/show', [App\Http\Controllers\VehicleController::class, 'show'])->name('vehicles.show');
    Route::post('/vehicles', [App\Http\Controllers\VehicleController::class, 'store'])->name('vehicles.store');
    Route::put('/vehicles/{id}', [App\Http\Controllers\VehicleController::class, 'update'])->name('vehicles.update');
});

Route::middleware(['auth', 'verified', 'permission:breathing-apparatuses.manage'])->group(function () {
    Route::get('/breathing-apparatuses', [App\Http\Controllers\BreathingApparatusController::class, 'index'])->name('breathing-apparatuses.index');
    Route::get('/breathing-apparatuses/create', [App\Http\Controllers\BreathingApparatusController::class, 'create'])->name('breathing-apparatuses.create');
    Route::get('/breathing-apparatuses/{id}/show', [App\Http\Controllers\BreathingApparatusController::class, 'show'])->name('breathing-apparatuses.show');
    Route::post('/breathing-apparatuses', [App\Http\Controllers\BreathingApparatusController::class, 'store'])->name('breathing-apparatuses.store');
    Route::put('/breathing-apparatuses/{id}', [App\Http\Controllers\BreathingApparatusController::class, 'update'])->name('breathing-apparatuses.update');
});

Route::middleware(['auth', 'verified', 'permission:users.manage'])->group(function () {
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('users.create');
    Route::get('/users/{id}/show', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
});
require __DIR__.'/settings.php';