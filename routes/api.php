<?php

use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;


    // Route default untuk tes
    Route::get('/ping', function () {
        return response()->json(['message' => 'API is working!']);
    });

    // Authentication (Public)
    // Register
    Route::post('/register', [\App\Http\Controllers\Auth\AuthController::class, 'register']);

    // Login
    Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);

    // Email Verification (Public untuk verify link)
    Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\Auth\AuthController::class, 'verify'])
    ->middleware('signed')
    ->name('verification.verify');

    // Protected Routes (Login required)
    Route::middleware('auth:sanctum')->group(function () {

        // // Logout
        Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout']);

        // Kirim ulang link verifikasi
        Route::post('/email/verification-notification', [\App\Http\Controllers\Auth\AuthController::class, 'resend'])
        ->middleware('auth:sanctum')
        ->name('verification.send');

          // Profile
        Route::get('user/profile', [UserController::class, 'ShowProfile']);
        Route::post('user/profile', [UserController::class, 'update']);

        // Category
        Route::apiResource('/categories', CategoryController::class);

        //Post
        Route::apiResource('/posts', PostController::class);

        // Bookmark
        Route::get('/bookmarks', [BookmarkController::class, 'getAllData']);
        Route::post('/bookmarks/{post}', [BookmarkController::class, 'toggle']);

    });
    
    // Request reset link
    Route::post('/password/forgot', [UserController::class, 'sendResetLink']);
    
    // Reset password (setelah user klik link di email)
    Route::post('/password/reset', [UserController::class, 'resetPassword']);
    


   