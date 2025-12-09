<?php

namespace App\Mail;

use App\Models\EventBooking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\PDF;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;
    public $bookings;

    /**
     * Create a new message instance.
     */
    public function __construct(EventBooking $bookings)
    {
        $this->bookings = $bookings;
    }

    /**
     * Get the message envelope.
     */
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'Ticket Mail',
    //     );
    // }

    // /**
    //  * Get the message content definition.
    //  */
    // public function content(): Content
    // {
    //     return new Content(
    //         markdown: 'emails.ticket',
    //     );
    // }

    // /**
    //  * Get the attachments for the message.
    //  *
    //  * @return array<int, \Illuminate\Mail\Mailables\Attachment>
    //  */
    // public function attachments(): array
    // {
    //     return [];
    // }

    public function build()
    {
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.ticket_pdf', ['booking' => $this->bookings]);

        return $this->subject('Ticket Confirmation')
                    ->markdown('emails.ticket',['booking' => $this->bookings])
                    ->attachData($pdf->output(), 'ticket.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}
