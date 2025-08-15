<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::resource('/', ProductController::class);
Route::resource('products', ProductController::class);
Route::resource('products', ProductController::class);


