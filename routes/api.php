<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;

// REGISTER & LOGIN
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// API YANG MEMERLUKAN LOGIN
Route::middleware('auth:sanctum')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout']);

    // TAMPIL USERS
    Route::get('/users', [UserController::class, 'index']);

    // INSERT DATA
    Route::post('/users', [UserController::class, 'store']);

    // UPDATE DATA
    Route::put('/users/{id}', [UserController::class, 'update']);

    // DELETE DATA
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});