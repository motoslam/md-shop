<?php

use Illuminate\Support\Facades\Route;
use App\Infrastructure\Http\Controllers\CategoryController;

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/tree', [CategoryController::class, 'tree']);
    Route::get('/{id}', [CategoryController::class, 'show']);
    //Route::put('/{category}', [CategoryController::class, 'update']);
    //Route::delete('/{category}', [CategoryController::class, 'destroy']);
});
