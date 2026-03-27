<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComputerController;

Route::apiResource('computers', ComputerController::class);