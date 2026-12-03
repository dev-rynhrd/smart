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
 * Mailable reminder sent to target Admins (CFS/ICT) for upcoming, due-today, or overdue asset returns.
 */
class BorrowingDeadlineAdminMail extends Mailable
{
    use Queueable, SerializesModels, BuildsBorrowingDeadlineData;

    public string $recipientName;
    public string $borrowerName;
    public string $destinationName;
    public string $actionUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(SmartRequest $request, int $daysRemaining, ?string $recipientName = null)
    {
        $this->initializeBorrowingData($request, $daysRemaining);
        $this->recipientName = $recipientName ?? 'Admin';
        $this->borrowerName = $this->smartRequest->user?->name ?? 'User';
        $this->destinationName = $this->smartRequest->destination_name;
        $this->actionUrl = url('/smart/requests/' . $this->smartRequest->request_number);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $number = $this->smartRequest->request_number;

        if ($this->daysRemaining > 0) {
            $subject = "[SMART] Borrowing Return Due in {$this->daysRemaining} Day(s): {$number}";
        } elseif ($this->daysRemaining === 0) {
            $subject = "[SMART] Borrowing Return Due Today: {$number}";
        } else {
            $subject = "[SMART] Overdue Borrowing Return ({$this->milestoneLabel}): {$number}";
        }

        return new Envelope(subject: $subject);
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.borrowing_deadline_admin',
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
