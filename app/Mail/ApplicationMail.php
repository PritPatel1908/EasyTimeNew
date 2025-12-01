<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class ApplicationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $record;
    public $user;
    public $updated_by;
    public $status;
    public $hasNextLeavelFlow;
    public $levelNumber;
    public $nextLevel;

    /**
     * Create a new message instance.
     */
    public function __construct($record, $user, $authUserName, $status)
    {
        $this->record = $record;
        $this->user = $user;
        $this->updated_by = $authUserName;
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Submit Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mails.application-notify-mail',
            with: ['record' => $this->record, 'user' => $this->user, 'status' => $this->status, 'updated_by' => $this->updated_by],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
