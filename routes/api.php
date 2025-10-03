<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\Productcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


#Route::apiResource('products', Productcontroller::class);

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/


// routes/api.php
Route::group(['prefix' => 'product'], function () {
Route::get('/products', [Productcontroller::class, 'index']);
Route::post('/products', [Productcontroller::class, 'store']);
Route::get('/products/{id}', [Productcontroller::class, 'show']);
Route::put('/products/{id}', [Productcontroller::class, 'update']);
Route::delete('/products/{id}', [Productcontroller::class, 'destroy']);
});

//brandroute/api.php
Route::group(['prefix' => 'brand'], function () {
    Route::get('/brands', [BrandController::class, 'index']);
    Route::post('/brands', [BrandController::class, 'store']);
    Route::get('/brands/{id}', [BrandController::class, 'show']);
    Route::put('/brands/{id}', [BrandController::class, 'update']);
    Route::delete('/brands/{id}', [BrandController::class, 'destroy']);
    });