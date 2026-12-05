<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactSubmissionReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactSubmission $submission)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Contact Submission: ' . $this->submission->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'admin.emails.contact-submission',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
