<?php

namespace App\Mail;

use Illuminate\Mail\Mailables\Address;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    // public $name, $subject;

    // public function __construct($name, $subject)
    // {
    //     $this->name = $name;
    //     $this->subject = $subject;
    // }

    // public function envelope()
    // {
    //     return new Envelope(
    //         subject: "Feedback Received",
    //         from: new Address(getConfig('email'), name: getConfig('company-name')),
    //     );
    // }

    // public function content()
    // {
    //     return new Content(
    //         view: 'mail.feedback',
    //         with: [
    //             'name' => $this->name,
    //             'subject' => $this->subject,
    //         ]
    //     );
    // }

    // public function attachments()
    // {
    //     return [];
    // }


    public $name;
    public $userEmail;
    public $subject;
    public $messageContent;

    public function __construct($name, $userEmail, $subject, $messageContent)
    {
        $this->name = $name;
        $this->userEmail = $userEmail;
        $this->subject = $subject;
        $this->messageContent = $messageContent;
    }

    public function build()
    {
        return $this->subject("New Feedback Received: " . $this->subject)
            ->view("mail.feedback_notification")
            ->with([
                'name' => $this->name,
                'userEmail' => $this->userEmail,
                'subject' => $this->subject,
                'messageContent' => $this->messageContent,
            ]);
    }
}
