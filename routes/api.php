<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\TagController;

use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

//Authorization

//Bearer 3|b5TTPDiynzarti90rJxCF0tieP3fCNVzySFNRu1P37bb0b29

//user 1
//Bearer 2|WZ0TyrwSjFDNDDVWHKQmGpeH3bNZb3dehq04R5w3fb6eab4b
Route::prefix('v1')->group(function () {

    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/users', [UserController::class, 'users']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('posts', PostController::class);

        Route::get(
            '/posts/{post}/comments',
            [CommentController::class, 'index']
        );

        Route::post(
            '/posts/{post}/comments',
            [CommentController::class, 'store']
        );

        Route::post(
            '/tags',
            [TagController::class, 'store']
        );

        Route::apiResource('comments', CommentController::class)
            ->only(['update', 'destroy']);
    });
});