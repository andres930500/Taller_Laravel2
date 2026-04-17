<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComputerController;

Route::apiResource('computers', ComputerController::class);
Route::get('categories/active-with-computers', [CategoryController::class, 'activeWithComputers']);
Route::apiResource('categories', CategoryController::class);