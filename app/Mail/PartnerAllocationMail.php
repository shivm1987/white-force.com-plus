<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PartnerAllocationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $partner;
    public $positionCount;
    public $candidateCount;
    public $mailSubject;

    public function __construct($partner, $positionCount, $candidateCount, $mailSubject)
    {
        $this->partner        = $partner;
        $this->positionCount  = $positionCount;
        $this->candidateCount = $candidateCount;
        $this->mailSubject    = $mailSubject;
    }

    public function build()
    {
        return $this->subject($this->mailSubject)
                    ->view('emails.partner_allocation');
    }
}