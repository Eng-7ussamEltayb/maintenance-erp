<?php

namespace App\Mail;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskAssignedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $mailTitle;
    public $mailMessage;
    public $mailSubject;
    public $typeLabel;
    public $statusLabel;

    public function __construct(Task $task)
    {
        $this->task = $task;
        $this->mailSubject = 'تكليف مهمة جديدة رقم #' . $task->id;
        $this->mailTitle = 'تكليف مهمة جديدة';
        $this->mailMessage = 'تم تكليفكم بمهمة جديدة من خلال النظام. نرجو الاطلاع على التفاصيل التالية والبدء في التنفيذ وفق الأولوية المعتمدة.';
        $this->typeLabel = match ($task->task_type) {
            'visit' => 'زيارة دورية',
            'extra_visit' => 'زيارة إضافية',
            'emergency' => 'طوارئ',
            'general' => 'مهمة عامة',
            default => 'غير محدد',
        };
        $this->statusLabel = match ($task->status) {
            'done' => 'مكتملة',
            'pending' => 'متأخرة',
            'canceled' => 'ملغاة',
            default => 'تحت الإجراء',
        };
    }

    public function build()
    {
        return $this->subject($this->mailSubject)
            ->view('emails.task_assigned')
            ->text('emails.task_assigned_plain');
    }
}
