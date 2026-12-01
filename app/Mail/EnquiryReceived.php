<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

class EnquiryReceived extends Mailable
{
    public function __construct(public Enquiry $enquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New website enquiry from '.$this->enquiry->full_name,
            replyTo: [new Address($this->enquiry->email, $this->enquiry->full_name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.enquiry-received');
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $e = $this->enquiry;

        if (! $e->resume_path || ! $e->resume_disk) {
            return [];
        }

        if (! Storage::disk($e->resume_disk)->exists($e->resume_path)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk($e->resume_disk, $e->resume_path)
                ->as($e->resume_original_name ?: basename($e->resume_path)),
        ];
    }
}
