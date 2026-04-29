{{ $mailTitle }}

{{ $mailMessage }}

نطاق المهمة: {{ ($task->task_scope ?? '') === 'general' ? 'مهمة عامة' : 'مهمة عميل' }}
نوع المهمة: {{ match($task->task_type ?? '') { 'visit' => 'زيارة دورية', 'extra_visit' => 'زيارة إضافية', 'emergency' => 'طوارئ', 'general' => 'مهمة عامة', default => 'غير محدد' } }}
الحالة: {{ match($task->status ?? '') { 'done' => 'مكتملة', 'pending' => 'متأخرة', 'canceled' => 'ملغاة', default => 'تحت الإجراء' } }}
العميل: {{ $task->customer->name ?? 'غير مرتبط بعميل' }}
الموقع: {{ $task->site->site_name ?? 'لا يوجد موقع' }}

الوصف:
{{ $task->description ?: 'لا يوجد وصف' }}

هذه رسالة آلية من النظام.