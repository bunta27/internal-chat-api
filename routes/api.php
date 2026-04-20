<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DepartmentController;

Route::get('/users', [UserController::class, 'index']);
Route::get('/departments', [DepartmentController::class, 'index']);