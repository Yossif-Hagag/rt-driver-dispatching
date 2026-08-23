<?php

use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\TripController;
use Illuminate\Support\Facades\Route;

Route::post('/trips', [TripController::class, 'store']);
Route::get('/trips/{id}', [TripController::class, 'show']);
Route::post('/trips/{id}/accept', [TripController::class, 'accept']);
Route::patch('/trips/{id}/status', [TripController::class, 'updateStatus']);

Route::get('/drivers/available', [DriverController::class, 'available']);
Route::post('/drivers/{id}/location', [DriverController::class, 'updateLocation']);
