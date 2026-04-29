<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $mailTitle }}</title>
</head>
<body style="margin:0;padding:0;background:#f3f6fb;direction:rtl;text-align:right;font-family:Tahoma,Arial,sans-serif;color:#1f2937;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f3f6fb;margin:0;padding:28px 0;">
    <tr>
      <td align="center" style="padding:0 12px;">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:680px;background:#ffffff;border:1px solid #e5e7eb;border-radius:16px;overflow:hidden;">
          <tr>
            <td style="background:linear-gradient(135deg,#0f172a,#1d4ed8);padding:24px 28px;color:#ffffff;">
              <div style="font-size:22px;font-weight:700;line-height:1.6;">{{ $mailTitle }}</div>
              <div style="font-size:13px;color:#dbeafe;margin-top:6px;">Maintenance ERP</div>
            </td>
          </tr>
          <tr>
            <td style="padding:28px;">
              <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:14px 16px;margin-bottom:20px;font-size:14px;line-height:2;color:#1e3a8a;">
                {{ $mailMessage }}
              </div>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:separate;border-spacing:0 10px;margin-bottom:18px;">
                <tr>
                  <td style="width:170px;padding:0 0 6px;font-size:12px;font-weight:700;color:#64748b;">رقم المهمة</td>
                  <td style="padding:0 0 6px;font-size:14px;font-weight:700;color:#0f172a;">#{{ $task->id }}</td>
                </tr>
                <tr>
                  <td style="width:170px;padding:0 0 6px;font-size:12px;font-weight:700;color:#64748b;">نوع المهمة</td>
                  <td style="padding:0 0 6px;font-size:14px;font-weight:700;color:#0f172a;">{{ $typeLabel }}</td>
                </tr>
                <tr>
                  <td style="width:170px;padding:0 0 6px;font-size:12px;font-weight:700;color:#64748b;">حالة المهمة</td>
                  <td style="padding:0 0 6px;font-size:14px;font-weight:700;color:#0f172a;">{{ $statusLabel }}</td>
                </tr>
                <tr>
                  <td style="width:170px;padding:0 0 6px;font-size:12px;font-weight:700;color:#64748b;">العميل</td>
                  <td style="padding:0 0 6px;font-size:14px;font-weight:700;color:#0f172a;">{{ $task->customer->name ?? 'غير مرتبط بعميل' }}</td>
                </tr>
                <tr>
                  <td style="width:170px;padding:0 0 6px;font-size:12px;font-weight:700;color:#64748b;">الموقع</td>
                  <td style="padding:0 0 6px;font-size:14px;font-weight:700;color:#0f172a;">{{ $task->site->site_name ?? 'لا يوجد موقع' }}</td>
                </tr>
              </table>

              <div style="margin:18px 0 8px;font-size:13px;font-weight:700;color:#475569;">وصف المهمة</div>
              <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;font-size:14px;line-height:2;color:#334155;white-space:pre-line;">
                {{ $task->description ?: 'لا يوجد وصف للمهمة.' }}
              </div>
            </td>
          </tr>
          <tr>
            <td style="padding:0 28px 24px;font-size:11px;color:#94a3b8;line-height:1.9;">
              هذه رسالة آلية صادرة من النظام. يرجى عدم الرد المباشر عليها.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
