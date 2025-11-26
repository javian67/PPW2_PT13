<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobApiController;
use App\Http\Controllers\Api\ApplicationApiController;


// Latihan 4: Endpoint publik untuk daftar lowongan
Route::get('/public/jobs', [JobApiController::class, 'publicIndex']); 

// Route publik (tidak perlu token)
Route::get('/status', fn() => ['status' => 'API is running']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route terproteksi (membutuhkan token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn (Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);
    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationApiController::class, 'store']);
    Route::get('/applications', [ApplicationApiController::class, 'index']);
    
    // Latihan 2: Update status lamaran (admin only)
    Route::patch('/applications/{application}/status', [ApplicationApiController::class, 'updateStatus']); // Menggunakan PATCH
 

    // Jobs (CRUD API)
    Route::get('/jobs', [JobApiController::class, 'index']);
    Route::get('/jobs/{job}', [JobApiController::class, 'show']);
    Route::post('/jobs', [JobApiController::class, 'store']);
    Route::put('/jobs/{job}', [JobApiController::class, 'update']);
    Route::delete('/jobs/{job}', [JobApiController::class, 'destroy']);

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationApiController::class, 'store']);
    Route::get('/applications', [ApplicationApiController::class, 'index']);
});