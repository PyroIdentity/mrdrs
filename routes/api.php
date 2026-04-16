<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [App\Http\Controllers\API\AuthController::class, 'Register']);
Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show']);
Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update']);