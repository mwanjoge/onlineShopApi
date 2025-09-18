<?php

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('products', [ProductController::class, 'index']);
Route::get('products/{product}', [ProductController::class, 'show']);
Route::post('checkout', [OrderController::class, 'checkout']);

Route::middleware('auth:sanctum')->group(function() {
    Route::get('orders', [OrderController::class,'index']);
    Route::get('orders/{order}', [OrderController::class,'show']);
    Route::post('orders/{order}/pay', [PaymentController::class,'store']);
});
