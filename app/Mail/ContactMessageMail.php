<?php

namespace App\Mail;

use App\Models\Owner;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $payload;
    public ?Owner $owner;

    public function __construct(array $payload, ?Owner $owner = null)
    {
        $this->payload = $payload;
        $this->owner = $owner;
    }

    public function build()
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        $replyToEmail = $this->payload['email'] ?? null;
        $replyToName = $this->payload['name'] ?? null;

        $mail = $this->subject('رسالة تواصل جديدة: ' . ($this->payload['subject'] ?? 'بدون عنوان'))
            ->from($fromAddress, $fromName)
            ->view('emails.contact_message')
            ->text('emails.contact_message_plain');

        if (!empty($replyToEmail)) {
            $mail->replyTo($replyToEmail, $replyToName ?: null);
        }

        return $mail->withSymfonyMessage(function (Email $message) use ($fromAddress) {
            if (!empty($fromAddress)) {
                $message->returnPath($fromAddress);
            }
        });
    }
}

