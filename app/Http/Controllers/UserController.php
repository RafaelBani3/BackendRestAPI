<?php

namespace App\Http\Controllers;

use App\Events\ResetPasswordEvent;
use App\Http\Requests\UserProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Str;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function showProfile(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($this->userService->getProfile($request->user())),
        ]);
    }

    public function update(UserProfileRequest $request)
    {
        $user = $this->userService->updateProfile($request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => new UserResource($user),
        ]);
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->firstOrFail();

        // Hapus token lama
        DB::table('password_resets')->where('email', $user->email)->delete();

        $token = \Illuminate\Support\Str::random(64);

        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);

        event(new ResetPasswordEvent($user, $token));
        
        return response()->json([
            'success' => true,
            'message' => 'Reset password link sent to your email.',
        ]);
    }

}
