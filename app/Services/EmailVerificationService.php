<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Listeners\SendVerifyEmail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class EmailVerificationService
{
    // Verifikasi Email
     public function send($user)
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        event(new UserRegistered($user, $verificationUrl));

        return [
            'status' => true,
            'message' => 'Email verifikasi telah dikirim ke ' . $user->email,
        ];
    }

    public function verify($id, $hash)
    {
        // verifikasi 
        $user = User::findOrFail($id);

        if (!hash_equals(sha1($user->email), $hash)) {
            return ['status' => false, 'message' => 'Token verifikasi tidak valid'];
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return ['status' => true, 'message' => 'Email berhasil diverifikasi'];
    }

    // Resend email verifikasi.
    public function resend(User $user)
    {
        $this->send($user);
    }
}

?>