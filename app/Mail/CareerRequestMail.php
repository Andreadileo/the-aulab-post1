<?php

namespace App\Mail;

use App\Models\WorkRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CareerRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WorkRequest $workRequest)
    {
    }

    public function build()
    {
        return $this->subject('Nuova candidatura - The Aulab Post')
            ->view('emails.career-request');
    }
}
