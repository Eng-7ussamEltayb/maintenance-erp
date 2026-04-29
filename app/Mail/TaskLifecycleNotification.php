<?php

namespace App\Mail;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;

class TaskLifecycleNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $mailTitle;
    public $mailMessage;
    public $mailSubject;

    public function __construct(Task $task, string $mailSubject, string $mailTitle, string $mailMessage)
    {
        $this->task = $task;
        $this->mailSubject = $mailSubject;
        $this->mailTitle = $mailTitle;
        $this->mailMessage = $mailMessage;
    }

    public function build()
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        return $this->subject($this->mailSubject)
            ->from($fromAddress, $fromName)
            ->replyTo($fromAddress, $fromName)
            ->view('emails.task_lifecycle')
            ->text('emails.task_lifecycle_plain')
            ->withSymfonyMessage(function (Email $message) use ($fromAddress) {
                if (!empty($fromAddress)) {
                    $message->returnPath($fromAddress);
                }
            });
    }
}
