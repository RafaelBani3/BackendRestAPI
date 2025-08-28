<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


    // Route::post('/api/register', [AuthController::class, 'register']);

    // // kirim ulang link verifikasi
    // Route::post('/email/verification-notification', function (Request $request) {
    //     $request->user()->sendEmailVerificationNotification();
        
    //     return response()->json(['message' => 'Link verifikasi sudah dikirim']);
    // })->middleware(['auth:sanctum'])->name('verification.send');
    
    // // handle klik link verifikasi
    // Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    //     $request->fulfill();
        
    //     return response()->json(['message' => 'Email berhasil diverifikasi']);
    // })->middleware(['auth:sanctum', 'signed'])->name('verification.verify');
    
    
    // Route::post('/login', [AuthController::class, 'login']);
