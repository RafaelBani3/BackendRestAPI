<?php

namespace App\Services;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{

    protected UserRepository $userRepo;

    public function __construct(UserRepository $userRepo){
        $this->userRepo = $userRepo;
    }

    public function register(array $data)
    {
        $user = $this->userRepo->createUser($data);

        app(\App\Services\EmailVerificationService::class)->send($user);

        return response()->json([
            'message' => 'Registrasi berhasil. Silakan verifikasi email sebelum login.',
            'user'    => new UserResource($user),
        ], 201);
    }

    public function login(array $credentials)
    {
       
        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = Auth::user();

        if (! $user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => ['Email belum diverifikasi. Silahkan cek inbox Anda.']
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success'       => true,
            'message'       => 'Login Successfuly',
            'access_token'  => $token,
            'token_type'    => 'Bearer',
            'user'          => $user
        ]);
    }

    public function logout($user)
    {
        $user->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil']);
    }
}

?>