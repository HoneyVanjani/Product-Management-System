<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/',[ProductController::class,'index'])->name('index')->name('/');
Route::get('products/create',[ProductController::class,'create'])->name('create');
Route::post('products/store',[ProductController::class,'store'])->name('store');
Route::get('/products/{id}/edit',[ProductController::class,'edit']);
Route::put('/products/{id}/update',[ProductController::class,'update']);
Route::get('/products/{id}/delete',[ProductController::class,'destroy']);


