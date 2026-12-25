<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppApiController;


// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With,Content-Type');
header('Access-Control-Allow-Methods: POST,GET,OPTIONS');

// App API Routes
// Test routes
Route::get('test', [AppApiController::class, 'test']);
Route::get('status', [AppApiController::class, 'getStatus']);

// Position routes
Route::get('positions', [AppApiController::class, 'getPositionList']);
Route::get('positions/filter', [AppApiController::class, 'filterPositions']);

// State and City routes
Route::get('states', [AppApiController::class, 'getStates']);
Route::get('cities', [AppApiController::class, 'getCities']);

// Position names route
Route::get('position-names', [AppApiController::class, 'getUniquePositionNames']);

// Create User Account 
Route::post('create-app-user', [AppApiController::class, 'createAppUserAccount']);
