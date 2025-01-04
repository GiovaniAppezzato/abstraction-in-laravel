<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestConnectionController;
use App\Http\Controllers\User\UserController;

Route::get('/test-connection', TestConnectionController::class);

Route::prefix('users')->group(function () {
    Route::get('/without-pagination', [UserController::class, 'withoutPagination']);
});
Route::apiResource('/users', UserController::class);

Route::group(['middleware' => 'auth:sanctum'], function () {
    //
});
