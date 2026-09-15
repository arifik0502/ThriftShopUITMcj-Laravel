<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Original: sendPaymentSuccessEmail() in mailer.php — also dead code in
 * the original app (no DuitNow call existed). Sent by CheckoutController
 * once the (simulated) payment step succeeds.
 */
class PaymentSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public string $paymentReference)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Payment Received - Order #'.$this->order->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-success',
        );
    }
}
