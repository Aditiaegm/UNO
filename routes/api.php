<?php

use App\Http\Controllers\Api\MapsApiController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\ItemApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// U.N.O Maps Endpoints (Shared by Website + Mobile)
Route::prefix('maps')->group(function () {
    Route::get('/config', [MapsApiController::class, 'config']);
    Route::get('/items', [MapsApiController::class, 'items']);
    Route::get('/items/nearby', [MapsApiController::class, 'nearby']);
    Route::get('/items/{id}', [MapsApiController::class, 'show']);
});

Route::put('/items/{item}/location', [MapsApiController::class, 'updateLocation'])
    ->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Authentication (Sanctum token-based for Mobile)
    Route::prefix('auth')->group(function () {
        Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:15,1');
        Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:15,1');
        Route::post('/forgot-password', [AuthApiController::class, 'forgotPassword'])->middleware('throttle:10,1');

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthApiController::class, 'me']);
            Route::post('/logout', [AuthApiController::class, 'logout']);
        });
    });

    // Public Marketplace Browsing
    Route::get('/categories', [ItemApiController::class, 'categories']);
    Route::get('/items', [ItemApiController::class, 'index']);
    Route::get('/items/{slugOrId}', [ItemApiController::class, 'show']);

    // Authenticated User & Renter Home
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/switch-mode', [AuthApiController::class, 'switchMode']);
        Route::get('/renter/home', [ItemApiController::class, 'renterHome'])->middleware('role:renter');
    });
});
