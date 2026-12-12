<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** ইমেইলে OTP — লেখা ও ব্র্যান্ডিং অ্যাডমিন সেটিংস থেকে */
class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code, public string $purpose = 'login') {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: setting('site.name', 'হীবা').' — আপনার যাচাই কোড');
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.otp-code',
            with: [
                'code' => $this->code,
                'minutes' => (int) setting('otp.expiry_minutes', 5),
                'siteName' => setting('site.name', __t('হীবা')),
                'supportPhone' => setting('site.support_phone'),
                'purpose' => $this->purpose,
            ],
        );
    }
}
