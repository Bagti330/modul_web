<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;

// 1. PUBLIC ROUTES (Bisa diakses tanpa token)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::apiResource('media', MediaController::class)->only(['index', 'show']);

// 2. PROTECTED ROUTES (Semua user yang sudah login: role user & creator)
Route::middleware('auth:api')->group(function () {
    // Koleksi User
    Route::get('/users/{user}/collection', [UserController::class, 'collection']);
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    // 3. CREATOR STUDIO (Khusus role:creator)
    Route::prefix('creator-studio')->middleware('role:creator')->group(function () {
        Route::apiResource('media', MediaController::class)->except(['index', 'show']);
    });
});
