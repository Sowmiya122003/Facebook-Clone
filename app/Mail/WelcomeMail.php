<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $name;
    public function __construct($name)
    {
        $this->name = $name;
        // dd($this->name);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to Facebook, '.$this->name,
        );
        }

        /**
         * Get the message content definition.
        */
        public function content(): Content
        {
        // dd($this->name);
        return new Content(
            view: 'emails.welcomemail',
            with: [
                'name' => $this->name
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        \Log::info('111');
        $path= storage_path('app/public/1778560559_Screenshot from 2026-05-11 17-51-46.png');
        return [
            Attachment::fromPath($path)->as('facebook.png')->withMime('image/png')
        ];
    }
}
