<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/changes', [App\Http\Controllers\ChangeController::class, 'index'])->middleware(['auth', 'verified'])->name('changes.index');
Route::get('/changes/create', [App\Http\Controllers\ChangeController::class, 'create'])->middleware(['auth', 'verified'])->name('changes.create');
Route::post('/changes', [App\Http\Controllers\ChangeController::class, 'store'])->middleware(['auth', 'verified'])->name('changes.store');

Route::get('/vehicles', [App\Http\Controllers\VehicleController::class, 'index'])->middleware(['auth', 'verified'])->name('vehicles.index');
Route::get('/vehicles/create', [App\Http\Controllers\VehicleController::class, 'create'])->middleware(['auth', 'verified'])->name('vehicles.create');
Route::post('/vehicles', [App\Http\Controllers\VehicleController::class, 'store'])->middleware(['auth', 'verified'])->name('vehicles.store');

Route::get('/breathing-apparatuses', [App\Http\Controllers\BreathingApparatusController::class, 'index'])->middleware(['auth', 'verified'])->name('breathing-apparatuses.index');
Route::get('/breathing-apparatuses/create', [App\Http\Controllers\BreathingApparatusController::class, 'create'])->middleware(['auth', 'verified'])->name('breathing-apparatuses.create');
Route::get('/breathing-apparatuses/{id}/edit', [App\Http\Controllers\BreathingApparatusController::class, 'edit'])->middleware(['auth', 'verified'])->name('breathing-apparatuses.edit');
Route::post('/breathing-apparatuses', [App\Http\Controllers\BreathingApparatusController::class, 'store'])->middleware(['auth', 'verified'])->name('breathing-apparatuses.store');

require __DIR__.'/settings.php';