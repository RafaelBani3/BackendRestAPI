<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Services\EmailVerificationService;


class AuthController extends Controller
{
    protected AuthService $authService;

    
    // Handle Click Verifikasi Email
    protected $emailVerificationService;
    

    public function __construct(AuthService $authService, EmailVerificationService $emailVerificationService)
    {
        $this->authService = $authService;
        $this->emailVerificationService = $emailVerificationService;

    }

    // Register
    public function register(RegisterRequest $request){

        return $this->authService->register($request->validated());
        
    }

    // Verifikasi Email
    public function verify($id, $hash)
    {
        $result = $this->emailVerificationService->verify($id, $hash);

        return response()->json([
            'message' => $result['message']
        ], $result['status'] ? 200 : 403);
    }

    // // Resend Email Verifikasi
    public function resend(Request $request)
    {
        $result = $this->emailVerificationService->resend($request->user());

        return response()->json(['message' => $result['message']], $result['status'] ? 200 : 400);
    }

    // Login    
    public function login(LoginRequest  $request)
    {
        
        return $this->authService->login($request->validated());

    }

    // Logout
    public function logout(Request $request)
    {
        return $this->authService->logout($request->user());
    }
}
