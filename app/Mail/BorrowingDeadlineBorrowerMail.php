<?php

namespace App\Mail;

use App\Mail\Concerns\BuildsBorrowingDeadlineData;
use App\Models\Request\Request as SmartRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable reminder sent to the borrower for upcoming, due-today, or overdue asset returns.
 */
class BorrowingDeadlineBorrowerMail extends Mailable
{
    use Queueable, SerializesModels, BuildsBorrowingDeadlineData;

    public string $recipientName;

    /**
     * Create a new message instance.
     */
    public function __construct(SmartRequest $request, int $daysRemaining)
    {
        $this->initializeBorrowingData($request, $daysRemaining);
        $this->recipientName = $this->smartRequest->user?->name ?? 'User';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $number = $this->smartRequest->request_number;

        if ($this->daysRemaining > 0) {
            $subject = "[SMART] Asset Return Reminder ({$this->milestoneLabel}): {$number}";
        } elseif ($this->daysRemaining === 0) {
            $subject = "[SMART] Asset Return Due Today ({$this->milestoneLabel}): {$number}";
        } else {
            $subject = "[SMART] Overdue Asset Return Notice ({$this->milestoneLabel}): {$number}";
        }

        return new Envelope(subject: $subject);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing_deadline_borrower',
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
