<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoleAccessController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
    });
});

Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/access', [RoleAccessController::class, 'adminAccess']);
});

Route::middleware(['auth:api', 'role:user'])->prefix('user')->group(function () {
    Route::get('/access', [RoleAccessController::class, 'userAccess']);
});
