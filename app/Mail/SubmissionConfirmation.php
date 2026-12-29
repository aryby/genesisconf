<?php

namespace App\Mail;

use App\Models\PaperSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubmissionConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PaperSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your GENESIS 2027 paper submission has been received',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.submission-confirmation',
        );
    }
}
