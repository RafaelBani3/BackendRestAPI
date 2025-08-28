<?php

namespace App\Listeners;

use App\Events\PostCreated;
use App\Mail\PostCreatedMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendPostCreatedNotification implements ShouldQueue
{

    /**
     * Handle the event.
     */
    public function handle(PostCreated $event): void
    {
        // $post = $event->post->load('user');
        // Mail::to($post->user->email)->queue(new PostCreatedMail($post));

        // Kirim ke semua user yang ada!
        $post = $event->post;

        $users = User::all();

        foreach ($users as $user) {
            Mail::to($user->email)->queue(new PostCreatedMail($post));
        }
    }
}
