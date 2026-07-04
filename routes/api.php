<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::post('/add-to-cart/{id}/{qty?}/{clear?}', [ProductController::class, 'addProductToCart'])->middleware('auth:sanctum');
Route::get('/view-cart/{clear?}', [ProductController::class, 'viewCartItems'])->middleware('auth:sanctum');

Route::prefix('products')->group(function () {
    Route::post('/test/store', [ProductController::class, 'storeProductInCacheStore']);
    Route::get('/list/{clear?}', [ProductController::class, 'getProductCatalog']);
    // Route::get('/view/{id}', [ProductController::class, 'viewProduct']);
});

// Public
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
});
