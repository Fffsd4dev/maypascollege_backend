<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * The payment confirmation data
     * @var array
     */
    public $payment;

    /**
     * Create a new message instance
     *
     * @param array $paymentData
     * @return void
     */
    public function __construct(array $paymentData)
    {
        $this->payment = $paymentData;
    }

    /**
     * Get the message envelope
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Confirmation - ' . $this->payment['course_name'],
        );
    }

    /**
     * Get the message content definition
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payment_confirmation',
            with: [
                'payment' => $this->payment,
            ]
        );
    }

    /**
     * Get the attachments
     */
    public function attachments(): array
    {
        return [];
    }
}