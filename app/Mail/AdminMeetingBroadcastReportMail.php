<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminMeetingBroadcastReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public int $sentCount;
    public int $failedCount;
    public int $totalTargeted;
    public string $meetingLink;
    public ?string $meetingId;
    public ?string $meetingPasscode;
    public string $sessionTime;
    public string $targetTitle;
    public string $sentAt;
    public ?string $customNote;
    public array $failedEmails;

    public function __construct(
        int $sentCount,
        int $failedCount,
        int $totalTargeted,
        string $meetingLink,
        ?string $meetingId,
        ?string $meetingPasscode,
        string $sessionTime,
        string $targetTitle,
        string $sentAt,
        ?string $customNote = null,
        array $failedEmails = []
    ) {
        $this->sentCount = $sentCount;
        $this->failedCount = $failedCount;
        $this->totalTargeted = $totalTargeted;
        $this->meetingLink = $meetingLink;
        $this->meetingId = $meetingId;
        $this->meetingPasscode = $meetingPasscode;
        $this->sessionTime = $sessionTime;
        $this->targetTitle = $targetTitle;
        $this->sentAt = $sentAt;
        $this->customNote = $customNote;
        $this->failedEmails = $failedEmails;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "✅ Meeting Link Broadcast Report: {$this->sentCount} Member(s) Notified",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.seminars.admin-broadcast-report',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
