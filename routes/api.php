<?php

use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\ItemController as ApiItemController;
use App\Http\Controllers\Api\PeminjamanController as ApiPeminjamanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::post('/login', [ApiAuthController::class, 'login']);
    Route::post('/register', [ApiAuthController::class, 'register']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [ApiAuthController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
        Route::put('/user/profile', [ApiAuthController::class, 'updateProfile']);

        // Items
        Route::get('/items', [ApiItemController::class, 'index']);
        Route::post('/items', [ApiItemController::class, 'store']);
        Route::put('/items/{item}', [ApiItemController::class, 'update']);
        Route::delete('/items/{item}', [ApiItemController::class, 'destroy']);

        // Borrowings (Peminjaman)
        Route::get('/borrowings', [ApiPeminjamanController::class, 'index']);
        Route::post('/borrowings', [ApiPeminjamanController::class, 'store']);
        Route::match(['put', 'patch'], '/borrowings/{peminjaman}/status', [ApiPeminjamanController::class, 'updateStatus']);
        Route::delete('/borrowings/{peminjaman}', [ApiPeminjamanController::class, 'destroy']);
    });
});
