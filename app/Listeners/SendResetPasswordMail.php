<?php

namespace App\Listeners;

use App\Events\ResetPasswordEvent;
use App\Mail\ResetPasswordMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendResetPasswordMail implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ResetPasswordEvent $event): void
    {
        $user = $event->user;
        $token = $event->token;

        $resetUrl = url("/reset-password?token={$token}&email={$user->email}");

        Mail::to($user->email)->queue(new ResetPasswordMail($resetUrl));

    }
}
