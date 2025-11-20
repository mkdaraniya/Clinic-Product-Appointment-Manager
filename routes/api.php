<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LookupController;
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
    // Auth routes
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/password/email', [AuthController::class, 'sendResetLink']);
    Route::post('auth/password/reset', [AuthController::class, 'resetPassword']);

    Route::middleware(['auth:sanctum', 'verified.api'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);

        // Product Routes
        Route::prefix('products')->name('products.')->controller(\App\Http\Controllers\Api\ProductController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('/{product}', 'show')->name('show');
            Route::put('/{product}', 'update')->name('update');
            Route::delete('/{product}', 'destroy')->name('destroy');
        });

        // Appointment Routes
        Route::prefix('appointments')->name('appointments.')
            ->controller(\App\Http\Controllers\Api\AppointmentController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::get('/{appointment}', 'show')->name('show');
                Route::put('/{appointment}', 'update')->name('update');
                Route::delete('/{appointment}', 'destroy')->name('destroy');
            });


        // Lookups
        Route::prefix('lookups')->name('lookups.')->controller(LookupController::class)->group(function () {
            Route::get('categories', 'categories')->name('categories');
            Route::get('subcategories/{category}', 'subcategories')->name('subcategories');
            Route::get('clinicians', 'clinicians')->name('clinicians');
        });
    });
});
