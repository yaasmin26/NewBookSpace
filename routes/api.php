<?php

use App\Http\Controllers\Api\LoanController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MemberController;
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

// Public catalog endpoints (Anggota 2)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}', [CategoryController::class, 'show']);
Route::get('/categories/{category}/books', [CategoryController::class, 'books']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);

// Admin-only CRUD & Storage management endpoints (Anggota 2)
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::match(['put', 'patch'], '/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

    Route::post('/books', [BookController::class, 'store']);
    Route::post('/books/{book}', [BookController::class, 'update']);
    Route::match(['put', 'patch'], '/books/{book}', [BookController::class, 'update']);
    Route::post('/books/{book}/cover', [BookController::class, 'uploadCover']);
    Route::delete('/books/{book}/cover', [BookController::class, 'destroyCover']);
    Route::delete('/books/{book}', [BookController::class, 'destroy']);

    Route::apiResource('members', MemberController::class);
    Route::patch('/members/{member}/status', [MemberController::class, 'updateStatus']);
});

// Dashboard & Peminjaman & Pengembalian (Anggota 3)
Route::middleware(['auth:api', 'role:user,admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

Route::middleware(['auth:api', 'role:user,admin'])->prefix('loans')->group(function () {
    Route::get('/', [LoanController::class, 'index']);
    Route::post('/', [LoanController::class, 'store']);
    Route::get('/{loan}', [LoanController::class, 'show']);
    Route::match(['post', 'patch'], '/{loan}/return', [LoanController::class, 'returnBook']);
});