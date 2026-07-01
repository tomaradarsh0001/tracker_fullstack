<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\LocationController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register-device',
    [DeviceController::class,'register']);

Route::post('/location',
    [LocationController::class,'store']);

Route::get('/device/{device}',
    [LocationController::class,'show']);

Route::get('/device/{device}/history',
    [LocationController::class,'history']);
Route::post(
    '/location',
    [LocationController::class,'store']
);