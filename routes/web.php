<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\WorshipPlaceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Public Routes
Route::view('/', 'home')->name('home');
Route::get('/map', [MapController::class, 'index'])->name('map.index');
Route::get('/map/geojson', [MapController::class, 'getGeoJSON'])->name('map.geojson');
Route::get('/map/{id}', [MapController::class, 'show'])->name('map.show');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Worship Places CRUD
    Route::get('/worship_places/export', [WorshipPlaceController::class, 'export'])->name('worship_places.export');
    Route::resource('worship_places', WorshipPlaceController::class);
});
