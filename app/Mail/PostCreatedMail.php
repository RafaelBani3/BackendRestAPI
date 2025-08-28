<?php

namespace App\Mail;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PostCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public Post $post;

    public function __construct(Post $post)
    {
        $this->post = $post->load('user');
    }

    public function build()
    {
        return 
            $this->subject('Postingan Baru Dibuat: '.$this->post->title_post)
               ->markdown('emails.posts.created', [
                    'post'   => $this->post,
                    'author' => $this->post->user?->name,
               ]);
    }


}
