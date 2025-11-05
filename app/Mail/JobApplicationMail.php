<?php

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $applicant;
    public $resumePath;

    public function __construct($job, $applicant, $resumePath)
    {
        $this->job = $job;
        $this->applicant = $applicant;
        $this->resumePath = $resumePath;
    }

    public function build()
    {
        $email = $this->subject('New Job Application - ' . $this->job->job_title)
                      ->view('emails.job_application')
                      ->with([
                          'job' => $this->job,
                          'applicant' => $this->applicant,
                      ]);

        if ($this->resumePath && file_exists(storage_path('app/public/' . $this->resumePath))) {
            $email->attach(storage_path('app/public/' . $this->resumePath));
        }

        return $email;
    }
}
