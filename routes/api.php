<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarBrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarModelController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/brands', [CarBrandController::class, 'index']);
Route::get('/brands/{brand}/models', [CarModelController::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('cars', CarController::class);
});

Route::middleware('auth:sanctum')->get('/me', [AuthController::class, 'me']);
