<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PositionCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $position;
    public ?string $senderEmail;

    public function __construct(array $position, ?string $senderEmail = null)
    {
        $this->position = $position;
        $this->senderEmail = $senderEmail;
    }

    public function build()
    {
        $mail = $this->subject('New Position Created: ' . $this->position['title'])
            ->view('emails.position_created');

        if ($this->senderEmail) {
            $mail->from($this->senderEmail, config('mail.from.name'));
        }

        return $mail;
    }
}
