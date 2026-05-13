<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::resource('products', ProductController::class);
Route::resource('employees', EmployeeController::class);
