<?php

namespace App\Mail;

use App\Models\PostedJob;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobApplicationNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $user;

    public function __construct(PostedJob $job, User $user)
    {
        $this->job = $job;
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('New Job Application Received')
                    ->markdown('emails.job_application');
    }
}
