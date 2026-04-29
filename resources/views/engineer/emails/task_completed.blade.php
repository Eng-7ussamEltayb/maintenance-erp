<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; background-color: #f4f7fa; padding: 20px; }
        .container { background-color: #ffffff; max-width: 600px; margin: 0 auto; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { background-color: #b32025; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; line-height: 1.6; color: #333; }
        .footer { background-color: #f8fafc; padding: 15px; text-align: center; font-size: 12px; color: #777; border-top: 1px solid #eee; }
        .report-box { background-color: #f8fafc; padding: 15px; border-right: 4px solid #b32025; margin-top: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">شريان الغربية لأدوات ومواد السلامة</h2>
            <p style="margin:5px 0 0 0; font-size: 14px;">إشعار إنجاز زيارة فنية</p>
        </div>
        <div class="content">
            <p><strong>عزيزنا العميل / {{ optional($task->customer)->name }}،</strong></p>
            <p>نفيدكم علماً بأنه قد تم الانتهاء من الزيارة الميدانية وأعمال الصيانة المطلوبة بنجاح.</p>
            
            <table style="width:100%; margin-top:20px; border-collapse: collapse;">
                <tr><td style="padding:8px; border-bottom:1px solid #eee;"><strong>الموقع:</strong></td><td style="padding:8px; border-bottom:1px solid #eee;">{{ optional($task->site)->site_name }}</td></tr>
                <tr><td style="padding:8px; border-bottom:1px solid #eee;"><strong>المهندس المنفذ:</strong></td><td style="padding:8px; border-bottom:1px solid #eee;">م. {{ optional($task->engineer)->name }}</td></tr>
                <tr><td style="padding:8px; border-bottom:1px solid #eee;"><strong>تاريخ الإنجاز:</strong></td><td style="padding:8px; border-bottom:1px solid #eee;">{{ $task->completed_at ? \Carbon\Carbon::parse($task->completed_at)->format('Y-m-d H:i') : now()->format('Y-m-d H:i') }}</td></tr>
            </table>

            <div class="report-box">
                <h4 style="margin-top:0; color:#b32025;">التقرير الفني وملاحظات المهندس:</h4>
                <p style="margin:0;">{{ $task->engineer_report }}</p>
            </div>
            
            <p style="margin-top:20px;">شكراً لثقتكم بنا، ونسعد دائماً بخدمتكم.</p>
        </div>
        <div class="footer">
            هذه رسالة تلقائية من نظام HoTzone ERP - يرجى عدم الرد عليها.
        </div>
    </div>
</body>
</html>