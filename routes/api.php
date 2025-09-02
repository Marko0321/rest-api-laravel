<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\B2C\CategoryController as B2CCategoryController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Illuminate\Support\Facades\Route;


Route::post('admin/login', [AuthController::class, 'login']);

Route::middleware('jwt.auth')->prefix('admin')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('products', AdminProductController::class);
    Route::apiResource('categories', AdminCategoryController::class);

    });

Route::get('categories/tree', [B2CCategoryController::class, 'tree']);
Route::get('categories/{id}/products',[B2CCategoryController::class, 'products']);

