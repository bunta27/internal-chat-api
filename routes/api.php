<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\GroupController;

Route::get('/users', [UserController::class, 'index']);
Route::get('/departments', [DepartmentController::class, 'index']);
Route::get('/messages', [MessageController::class, 'index']);
Route::post('/messages', [MessageController::class, 'store']);
Route::get('/groups', [GroupController::class, 'index']);
Route::post('/groups', [GroupController::class, 'store']);
Route::delete('/groups/{id}', [GroupController::class, 'destroy']);
Route::patch('/groups/{id}', [GroupController::class, 'update']);