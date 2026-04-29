<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $mailTitle }}</title>
  <style>
    body{margin:0;padding:0;background:#f4f6f8;font-family:Tahoma,Arial,sans-serif;direction:rtl;text-align:right}
    .container{width:100%;background:#f4f6f8;padding:24px 10px}
    .card{max-width:640px;margin:0 auto;background:#fff;border:1px solid #dbe2ea;border-radius:12px;overflow:hidden}
    .head{background:#0f172a;color:#fff;padding:18px 20px}
    .title{margin:0;font-size:20px;font-weight:700}
    .sub{margin:6px 0 0;font-size:12px;color:#cbd5e1}
    .body{padding:18px 20px}
    .msg{background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 14px;color:#1e3a8a;font-size:14px;line-height:1.9;margin-bottom:14px}
    .table{width:100%;border-collapse:collapse;font-size:13px;color:#0f172a}
    .table td{border:1px solid #e2e8f0;padding:10px 12px;vertical-align:top}
    .table .key{width:160px;background:#f8fafc;font-weight:700;color:#334155}
    .foot{margin-top:14px;font-size:11px;color:#94a3b8;line-height:1.8}
    @media only screen and (max-width:600px){
      .body{padding:14px}
      .head{padding:14px}
      .title{font-size:17px}
      .table .key{width:120px}
    }
  </style>
</head>
@php
  $typeLabel = match($task->task_type ?? '') {
    'visit' => 'زيارة دورية',
    'extra_visit' => 'زيارة إضافية',
    'emergency' => 'طوارئ',
    'general' => 'مهمة عامة',
    default => 'غير محدد',
  };

  $statusLabel = match($task->status ?? '') {
    'done' => 'مكتملة',
    'pending' => 'متأخرة',
    'canceled' => 'ملغاة',
    default => 'تحت الإجراء',
  };

  $scopeLabel = ($task->task_scope ?? '') === 'general' ? 'مهمة عامة' : 'مهمة عميل';
@endphp
<body>
  <div class="container">
    <div class="card">
      <div class="head">
        <h1 class="title">{{ $mailTitle }}</h1>
        <p class="sub">Maintenance ERP • إشعار تلقائي</p>
      </div>

      <div class="body">
        <div class="msg">{{ $mailMessage }}</div>

        <table class="table" role="presentation" cellpadding="0" cellspacing="0">
          <tr>
            <td class="key">نطاق المهمة</td>
            <td>{{ $scopeLabel }}</td>
          </tr>
          <tr>
            <td class="key">نوع المهمة</td>
            <td>{{ $typeLabel }}</td>
          </tr>
          <tr>
            <td class="key">حالة المهمة</td>
            <td>{{ $statusLabel }}</td>
          </tr>
          <tr>
            <td class="key">العميل</td>
            <td>{{ $task->customer->name ?? 'غير مرتبط بعميل' }}</td>
          </tr>
          <tr>
            <td class="key">الموقع</td>
            <td>{{ $task->site->site_name ?? 'لا يوجد موقع' }}</td>
          </tr>
          @if(!empty($task->emergency_visit_kind))
            <tr>
              <td class="key">تفاصيل زيارة الطوارئ</td>
              <td>
                {{ $task->emergency_visit_kind === 'contract' ? 'زيارة تعاقدية' : 'زيارة بفاتورة مستقلة' }}
                @if(!empty($task->emergency_visit_number))
                  — رقم {{ $task->emergency_visit_number }}
                @endif
              </td>
            </tr>
          @endif
          <tr>
            <td class="key">الوصف</td>
            <td>{!! nl2br(e($task->description ?: 'لا يوجد وصف')) !!}</td>
          </tr>
        </table>

        <div class="foot">هذه رسالة آلية من النظام، يُرجى عدم الرد المباشر عليها.</div>
      </div>
    </div>
  </div>
</body>
</html>
