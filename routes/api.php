<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/registration', [AuthController::class, 'registration']);

Route::prefix('profile')->group(function () {
    Route::get('/{id}', [ProfileController::class, 'getUser']);
});
