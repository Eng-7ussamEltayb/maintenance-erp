<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رسالة تواصل جديدة</title>
</head>
<body style="margin:0;padding:24px;background:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <div style="max-width:700px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#0f172a,#1e3a8a);color:#fff;padding:18px 20px;">
            <h2 style="margin:0 0 6px 0;font-size:20px;">رسالة تواصل جديدة</h2>
            <p style="margin:0;font-size:13px;opacity:.9;">
                {{ $owner?->name ?: 'Maintenance ERP' }}
            </p>
        </div>

        <div style="padding:20px;">
            <table style="width:100%;border-collapse:collapse;margin-bottom:16px;">
                <tr>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;width:150px;color:#64748b;font-weight:700;">الاسم</td>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;font-weight:700;">{{ $payload['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;color:#64748b;font-weight:700;">البريد الإلكتروني</td>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;font-weight:700;">{{ $payload['email'] }}</td>
                </tr>
                <tr>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;color:#64748b;font-weight:700;">رقم الجوال</td>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;font-weight:700;">{{ $payload['phone'] ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;color:#64748b;font-weight:700;">الموضوع</td>
                    <td style="padding:8px;border-bottom:1px solid #f1f5f9;font-weight:700;">{{ $payload['subject'] }}</td>
                </tr>
            </table>

            <h4 style="margin:0 0 8px 0;font-size:15px;">محتوى الرسالة</h4>
            <div style="padding:12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;white-space:pre-line;line-height:1.9;font-size:14px;">
                {{ $payload['message'] }}
            </div>
        </div>
    </div>
</body>
</html>

