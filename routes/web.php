<?php

use App\Http\Controllers\Frontend\ProductController;
use Illuminate\Support\Facades\Route;

// Route::get('/dashboard', function () {
//     return view('welcome');
// });
Route::get('/', [ProductController::class,'index']);
