<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class CandidateAppliedMail extends Mailable
{
  public $candidate;
  public $job;
  public $companyLogo;
  public $companyName;
  public $jobUrl;

  public function __construct($candidate, $job, $companyLogo = null, $companyName = null, $jobUrl = null)
  {
    $this->candidate = $candidate;
    $this->job = $job;
    $this->companyLogo = $companyLogo;
    $this->companyName = $companyName;
    $this->jobUrl = $jobUrl;
  }

  public function build()
  {
    return $this->subject('New Candidate Applied for ' . ($this->job->position_name ?? 'a position'))
      ->view('emails.candidate_applied_mail')
      ->with([
        'companyLogo' => $this->companyLogo,
        'companyName' => $this->companyName,
        'jobUrl' => $this->jobUrl,
      ]);
  }
}
