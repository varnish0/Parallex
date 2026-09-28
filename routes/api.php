<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users', [UserController::class, 'index']);
Route::post('/users/create', [UserController::class, 'store']);
Route::post('/users/login', [UserController::class, 'login']);
Route::put('/users/update_username', [UserController::class, 'updateUsername']);
Route::put('/users/update_email', [UserController::class, 'updateEmail']);
Route::put('/users/update_password', [UserController::class, 'updatePassword']);
Route::delete('/users/delete', [UserController::class, 'destroy']);
