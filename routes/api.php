<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::get('/product',[ProductController::class,'index']);
Route::post('/product/',[ProductController::class,'create']);
Route::get('/product/{id}',[ProductController::class,'show']);
Route::put('/product/edit/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}',[ProductController::class,'delete']);


Route::get('category',[CategoryController::class,'index']);
Route::post('category',[CategoryController::class,'create']);
Route::get('category/{id}',[CategoryController::class,'show']);
Route::put('category/edit/{id}', [CategoryController::class, 'update']);
Route::delete('category/{id}',[CategoryController::class,'delete']);
