<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MailToApplicant extends Mailable
{
    use Queueable, SerializesModels;

    public $name, $jobTitle;

    public function __construct($name, $jobTitle)
    {
        $this->name = $name;
        $this->jobTitle = $jobTitle;
    }

    public function envelope()
    {
        return new Envelope(
            subject: 'Successfully applied for job.',
            from: new Address(getConfig('email'), getConfig('company-name')),
        );
    }

    public function content()
    {
        return new Content(
            view: 'mail.applicant',
        );
    }

    public function attachments()
    {
        return [];
    }
}
