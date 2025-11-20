<?php

use App\Http\Controllers\Api\LookupController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->name('api.')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        // Product Routes
        Route::prefix('products')->name('products.')->controller(\App\Http\Controllers\Api\ProductController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{product}', 'show')->name('show');
            Route::put('/{product}', 'update')->name('update');
            Route::delete('/{product}', 'destroy')->name('destroy');
        });

        // Lookups
        Route::prefix('lookups')->name('lookups.')->controller(LookupController::class)->group(function () {
            Route::get('categories', 'categories')->name('categories');
            Route::get('subcategories/{category}', 'subcategories')->name('subcategories');
        });
    });
});
