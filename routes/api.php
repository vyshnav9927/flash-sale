<?php

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/add-to-cart/{id}/{qty?}', [ProductController::class, 'addProductToCart']);

Route::prefix('products')->group(function () {
    Route::post('/test/store', [ProductController::class, 'storeProductInCacheStore']);
    Route::get('/list', [ProductController::class, 'getProductCatalog']);
    // Route::get('/view/{id}', [ProductController::class, 'viewProduct']);
});
