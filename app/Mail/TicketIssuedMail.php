<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\TicketPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketIssuedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing(['ticketType.event', 'payment', 'tickets']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tiket Anda Telah Diterbitkan — ' . $this->order->order_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.ticket-issued',
        );
    }

    public function attachments(): array
    {
        $pdfService = app(TicketPdfService::class);

        return $this->order->tickets->map(function ($ticket) use ($pdfService) {
            return Attachment::fromData(
                fn () => $pdfService->render($ticket),
                'tiket-' . $ticket->ticket_code . '.pdf'
            )->withMime('application/pdf');
        })->all();
    }
}
