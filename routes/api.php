<?php

use Illuminate\Http\Request;


Route::post('/register', [App\Http\Controllers\AuthController::class, "register"]);
Route::post('/login', [App\Http\Controllers\AuthController::class, "login"]);
Route::get('/check-auth', [App\Http\Controllers\AuthController::class, "checkAuth"])->middleware('auth:api');

Route::prefix('users')->middleware('auth:api')->group(function () {
    Route::post('/', [App\Http\Controllers\UserController::class, 'store']);
    Route::get('/', [App\Http\Controllers\UserController::class, 'index']);
    Route::get('/{user}', [App\Http\Controllers\UserController::class, 'show']);
    Route::patch('/{user}', [App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/{user}', [App\Http\Controllers\UserController::class, 'destroy']);
    Route::patch('/restore/{id}', [App\Http\Controllers\UserController::class, 'restore']);
});

Route::prefix("categories")->middleware("auth:api")->group(function () {
    Route::post("/", [App\Http\Controllers\CategoryController::class, "store"]);
    Route::get("/", [App\Http\Controllers\CategoryController::class, "index"]);
    Route::get("/{category}", [App\Http\Controllers\CategoryController::class, "show"]);
    Route::patch("/{category}", [App\Http\Controllers\CategoryController::class, "update"]);
    Route::delete("/{category}", [App\Http\Controllers\CategoryController::class, "destroy"]);
});

Route::prefix('products')->middleware('auth:api')->group(function () {
    Route::post('/', [App\Http\Controllers\ProductController::class, 'store']);
    Route::get('/', [App\Http\Controllers\ProductController::class, 'index']);     
    Route::get('/archived', [App\Http\Controllers\ProductController::class, 'archived']); 
    Route::get('/{product}', [App\Http\Controllers\ProductController::class, 'show']);     
    Route::patch('/{product}', [App\Http\Controllers\ProductController::class, 'update']); 
    Route::patch('/{product}/archive', [App\Http\Controllers\ProductController::class, 'archive']); 
    Route::patch('/{product}/restore', [App\Http\Controllers\ProductController::class, 'restore']); 
});

Route::prefix('sales')->middleware('auth:api')->group(function () {
    Route::post('/', [App\Http\Controllers\SaleController::class, 'sale']);
    Route::get('/', [App\Http\Controllers\SaleController::class, 'index']);
    Route::get('/{sale}', [App\Http\Controllers\SaleController::class, 'show']);
    Route::patch('/{sale}', [App\Http\Controllers\SaleController::class, 'update']);
    Route::patch('/{sale}/void', [App\Http\Controllers\SaleController::class, 'void']);
});

Route::prefix("sale-items")->middleware("auth:api")->group(function () {
    Route::post("/", [App\Http\Controllers\SaleItemController::class, "store"]);
    Route::get("/", [App\Http\Controllers\SaleItemController::class, "index"]);
    Route::get("/{saleItem}", [App\Http\Controllers\SaleItemController::class, "show"]);
    Route::patch("/{saleItem}", [App\Http\Controllers\SaleItemController::class, "update"]);
    Route::delete("/{saleItem}", [App\Http\Controllers\SaleItemController::class, "destroy"]);
});

Route::prefix('payments')->middleware('auth:api')->group(function () {
    Route::post('/', [App\Http\Controllers\PaymentController::class, 'payment']);
    Route::get('/', [App\Http\Controllers\PaymentController::class, 'index']);
    Route::get('/{payment}', [App\Http\Controllers\PaymentController::class, 'show']);
    Route::patch('/{payment}', [App\Http\Controllers\PaymentController::class, 'update']);
});
