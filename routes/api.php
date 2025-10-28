<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderStatusController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TypeController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/hello', function () {
    return response()->json(['message' => 'Hello from Laravel API!']);
});

// categories
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories/{id}', [CategoryController::class, 'update']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

// types
Route::get('/types', [TypeController::class, 'index']);
Route::post('/types/{id}', [TypeController::class, 'update']);
Route::post('/types', [TypeController::class, 'store']);
Route::delete('/types/{id}', [TypeController::class, 'destroy']);

// tag
Route::get('/tags', [TagController::class, 'index']);
Route::post('/tags', [TagController::class, 'store']);
Route::post('/tags/{id}', [TagController::class, 'update']);
Route::delete('/tags/{id}', [TagController::class, 'destroy']);

//products
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products/{id}', [ProductController::class, 'update']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

// transport
Route::get('/transports', [OrderStatusController::class, 'index']);
Route::post('/transports', [OrderStatusController::class, 'store']);
Route::post('/transports/{id}', [OrderStatusController::class, 'update']);
Route::delete('/transports/{id}', [OrderStatusController::class, 'destroy']);

// orderstatus
Route::get('/orderstatus', [OrderStatusController::class, 'indexOrderStatus']);
Route::post('/orderstatus', [OrderStatusController::class, 'storeOrderStatus']);
Route::post('/orderstatus/{id}', [OrderStatusController::class, 'updateOrderStatus']);
Route::delete('/orderstatus/{id}', [OrderStatusController::class, 'destroyOrderStatus']);

// order
Route::get('/orders', [OrderController::class, 'index']);
Route::post('/orders', [OrderController::class, 'store']);
Route::post('/orders/{id}', [OrderController::class, 'update']);
Route::delete('/orders/{id}', [OrderController::class, 'destroy']);

// article
Route::get('/articles', [ArticleController::class, 'index']);
Route::post('/articles', [ArticleController::class, 'store']);
Route::post('/articles/{id}', [ArticleController::class, 'update']);
Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);
