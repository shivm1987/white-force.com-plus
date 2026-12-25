<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrescreeningRevertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $candidate_data;

    public function __construct($candidate_data)
    {
        $this->candidate_data = $candidate_data;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Pre-screening Completed: ' . ($this->candidate_data->candidate->name ?? 'Candidate') . ' - ' . ($this->candidate_data->position->position_name ?? ''),
        );
    }

    public function content()
    {
        return new Content(
            view: 'emails.prescreening_revert_mail',
            with: [
                'candidate_data' => $this->candidate_data,
            ],
        );
    }

    public function attachments()
    {
        return [];
    }
}
