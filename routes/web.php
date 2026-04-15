<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dishes.index');
});

Route::resource('products', ProductController::class);
Route::resource('dishes', DishController::class)->only(['index', 'create', 'store', 'destroy']);
