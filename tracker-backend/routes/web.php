<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DeviceDataController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Device routes
    Route::get('devices', [DeviceDataController::class, 'index'])->name('devices.index');
    Route::get('devices/{device}', [DeviceDataController::class, 'show'])->name('devices.show');
    
    // Additional routes
    Route::get('devices/{device}/locations', [DeviceDataController::class, 'getLocations'])->name('devices.locations');
    Route::get('devices-stats', [DeviceDataController::class, 'stats'])->name('devices.stats');
    Route::post('devices/{device}/update-status', [DeviceDataController::class, 'updateStatus'])->name('devices.update-status');
});

// API Routes for history

});

require __DIR__.'/auth.php';
