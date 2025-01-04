<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestConnectionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\UserController;

Route::get('/test-connection', TestConnectionController::class);

Route::post('/sign-in', [AuthController::class, 'signIn']);
Route::post('/sign-up', [AuthController::class, 'signUp']);

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::delete('/sign-out', [AuthController::class, 'signOut']);
    Route::put('/update-profile', [AuthController::class, 'updateProfile']);
    
    Route::prefix('users')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/without-pagination', [UserController::class, 'withoutPagination']);
    });
    Route::apiResource('/users', UserController::class);
});
