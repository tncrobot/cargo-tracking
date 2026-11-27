
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CargoApiController;
use App\Http\Controllers\Api\AuthController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Cargo API
    Route::apiResource('v1/cargos', CargoApiController::class);

});
