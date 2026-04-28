<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| API ROUTES
|--------------------------------------------------------------------------
*/

// AUTH ROUTES (PUBLIC)
Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// AGGREGATION (MARKETPLACE)

// COUNT PRODUCT PER SELLER (FIX: DIPINDAH KE ATAS {id})
Route::get('/products/count-by-seller', [ProductApiController::class, 'countBySeller']);

// GET PRODUCT DETAIL
Route::get('/products/{id}', [ProductApiController::class, 'show']);

// TRANSACTION SUMMARY
Route::get('/transactions/summary', [TransactionController::class, 'summary']);

// PROTECTED ROUTES (JWT)
Route::middleware([JwtMiddleware::class])->group(function () {

    Route::get('/profile', [AuthController::class, 'profile']);

    // SELLER ONLY (ROLE PROTECTION ADDED)
    Route::middleware([RoleMiddleware::class . ':seller'])->group(function () {

        Route::get('/products', [ProductApiController::class, 'index']);

        Route::post('/products', [ProductApiController::class, 'store']);

        Route::put('/products/{id}', [ProductApiController::class, 'update']);

        Route::delete('/products/{id}', [ProductApiController::class, 'destroy']);
    });

    Route::get('/transactions/detail', [TransactionController::class, 'detail']);
});