<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\WorshipPlaceController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public API Routes
Route::post('/login', [AuthController::class, 'login']);

Route::prefix('worship-places')->group(function () {
    Route::get('/', [WorshipPlaceController::class, 'index']);
    Route::get('/statistics', [WorshipPlaceController::class, 'statistics']);
    Route::get('/nearby', [WorshipPlaceController::class, 'nearby']);
    Route::get('/{id}', [WorshipPlaceController::class, 'show']);
});

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    
    Route::prefix('worship-places')->group(function () {
        Route::post('/', [WorshipPlaceController::class, 'store']);
        Route::put('/{id}', [WorshipPlaceController::class, 'update']);
        Route::post('/{id}', [WorshipPlaceController::class, 'update'])->name('worship-places.update.multipart');
        Route::delete('/{id}', [WorshipPlaceController::class, 'destroy']);
    });
});
