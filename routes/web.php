<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Productcontroller;

Route::get('/', function () {
return view('welcome');
});


Route::get('/product', [Productcontroller::class, 'index'])->name('product.index');
Route::get('/product/create', [Productcontroller::class, 'create'])->name('product.create');