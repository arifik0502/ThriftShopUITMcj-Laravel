<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Replaces sendVerificationEmail() from mailer.php (which built raw HTML
 * strings and shipped them through a manually-bootstrapped PHPMailer with
 * hardcoded Gmail credentials). Credentials now come from config/mail.php
 * (backed by .env); this class queues via ShouldQueue-free Mailable so it
 * still sends synchronously by default, matching original behaviour.
 */
class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $code)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Your UiTM Email - Thrift Marketplace',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.verification-code',
        );
    }
}
