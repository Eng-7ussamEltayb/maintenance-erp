@extends('layouts.app')

@section('content')
@php
    $dbPlans = collect();
    if (!empty($owner->upgrade_plans_json)) {
        $decoded = json_decode($owner->upgrade_plans_json, true);
        if (is_array($decoded)) {
            $dbPlans = collect($decoded)->filter(function ($item) {
                return is_array($item) && !empty($item['name']) && !empty($item['price']);
            })->values();
        }
    }

    $tiers = collect([
        [
            'name' => 'الباقة الأساسية',
            'tag' => 'الأكثر طلباً',
            'highlight' => true,
            'strength' => 60,
            'price' => '199 ريال / شهر',
            'features' => [
                'دومين خاص باسم الشركة مجاناً.',
                'إيميلات احترافية للشركة.',
                'شهادة حماية SSL مجانية.',
                'تكامل مع أجهزة الحضور والانصراف.',
                'توافق كامل مع جميع الأجهزة (كمبيوتر، هاتف، تابلت).',
                'إدارة العملاء والمواقع والعقود والزيارات.',
                'إدارة المهام للمهندسين مع تتبع الحالة.',
                'منصة خاصة للمهندس لإدارة مهامه وزياراته.',
                'إدارة المرفقات الأساسية.',
                'دعم فني مميز.',
            ],
        ],
        [
            'name' => 'الباقة المتقدمة',
            'tag' => 'الأكثر تطوراً',
            'highlight' => false,
            'strength' => 95,
            'price' => '399 ريال / شهر',
            'features' => [
                'كل مزايا الباقة الأساسية.',
                'متابعة دفعات العميل وربطها مع المالية.',
                'منصة خاصة للعميل لمتابعة العقود والدفعات والفواتير.',
                'تكاملات متقدمة مع الأنظمة المالية.',
                'تقارير تشغيل وKPI أوسع وتحليلات متقدمة.',
                'أتمتة متقدمة للعمليات وتحليلات تنبؤية.',
                'دعم فني أولوية عالية.',
                'توافق كامل مع جميع الأجهزة (كمبيوتر، هاتف، تابلت).',
            ],
        ],
    ]);

    $typeLabels = [
        'service' => 'طلب خدمة',
        'improvement' => 'طلب تحسين',
    ];

    $statusLabels = [
        'new' => 'جديد',
        'reviewed' => 'تحت المراجعة',
        'done' => 'تم التنفيذ',
    ];
@endphp

<style>
.upgrade-wrap { width: 100%; max-width: none; margin: 0; }
.upgrade-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(15,23,42,.25);
    margin-bottom: 14px;
}
.upgrade-title { font-size: 28px; font-weight: 900; margin: 0 0 8px; }
.upgrade-sub { opacity: .9; font-weight: 600; margin: 0; }
.upgrade-layout { display: grid; grid-template-columns: 1.55fr .95fr; gap: 14px; align-items: start; }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 12px; }
.plan-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; box-shadow: 0 6px 16px rgba(15,23,42,.06); }
.plan-card.featured { border-color: #f59e0b; box-shadow: 0 10px 25px rgba(245,158,11,.2); }
.plan-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; gap: 10px; }
.plan-name { font-size: 20px; font-weight: 900; color: #0f172a; }
.plan-tag { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 800; border-radius: 999px; padding: 4px 10px; }
.plan-price { font-size: 29px; font-weight: 900; color: #111827; margin-bottom: 8px; }
.plan-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; }
.plan-list li { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 7px 9px; font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.65; }
.plan-actions { margin-top: 12px; display: flex; justify-content: flex-start; }
.pick-btn { border: 1px solid #1d4ed8; background: linear-gradient(135deg, #1d4ed8, #1e40af); color: #fff; border-radius: 10px; padding: 8px 12px; font-size: 12px; font-weight: 900; cursor: pointer; box-shadow: 0 6px 14px rgba(37,99,235,.24); }
.request-stack { display:grid; gap:14px; }
.request-panel { border: 1px solid #e2e8f0; border-radius: 14px; background: #fff; box-shadow: 0 4px 12px rgba(15,23,42,.06); overflow: hidden; }
.request-head { padding: 12px 14px; border-bottom: 1px solid #e2e8f0; background: #f8fafc; }
.request-title { margin: 0; color: #0f172a; font-size: 16px; font-weight: 900; }
.request-body { padding: 14px; }
.status-alert { border-radius: 10px; padding: 10px 12px; margin-bottom: 12px; font-size: 13px; font-weight: 800; }
.status-alert.success { background: #ecfdf5; border: 1px solid #86efac; color: #166534; }
.status-alert.error { background: #fef2f2; border: 1px solid #fca5a5; color: #991b1b; }
.form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 10px; }
.form-label { color: #334155; font-size: 12px; font-weight: 800; }
.form-input, .form-textarea { border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: #0f172a; font-size: 13px; font-weight: 700; padding: 10px 11px; outline: none; transition: border-color .18s, box-shadow .18s; }
.form-input:focus, .form-textarea:focus { border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96,165,250,.18); }
.form-textarea { min-height: 120px; resize: vertical; line-height: 1.8; }
.field-error { color: #b91c1c; font-size: 11px; font-weight: 800; margin-top: 2px; }
.submit-btn { width: 100%; border: 1px solid #0f766e; background: linear-gradient(135deg, #0f766e, #115e59); color: #fff; border-radius: 10px; padding: 10px 12px; font-size: 13px; font-weight: 900; cursor: pointer; box-shadow: 0 6px 14px rgba(15,118,110,.24); }
.requests-table-card { margin-top:14px; background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 6px 16px rgba(15,23,42,.06); overflow:hidden; }
.requests-table-head { padding:14px 16px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:16px; font-weight:900; color:#0f172a; }
.requests-table { width:100%; border-collapse: collapse; }
.requests-table th, .requests-table td { padding:12px 14px; border-bottom:1px solid #f1f5f9; text-align:right; font-size:13px; }
.requests-table th { color:#64748b; font-weight:900; background:#fff; }
.badge-mini { display:inline-flex; align-items:center; padding:5px 10px; border-radius:999px; font-size:11px; font-weight:900; }
.badge-type-service { background:#eff6ff; color:#1d4ed8; }
.badge-type-improvement { background:#f5f3ff; color:#7c3aed; }
.badge-status { background:#ecfdf5; color:#166534; }
@media (max-width: 1080px) { .upgrade-layout { grid-template-columns: 1fr; } }
</style>

    <div class="upgrade-wrap">
        <div class="upgrade-hero">
            <h1 class="upgrade-title">طلبات الخدمة والتحسين</h1>
            <p class="upgrade-sub">اختر الباقة المطلوبة وأرسل الطلب، أو أرسل طلب تحسين مستقل. </p>
        </div>

    @if(session('success'))
        <div class="status-alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="status-alert error">{{ session('error') }}</div>
    @endif

    <div style="margin-bottom:18px; color:#b32025; font-weight:900; font-size:15px; text-align:center;">
        <i class="fas fa-exclamation-circle"></i> سعر التأسيس: 1999 ريال (مرة واحدة فقط عند الاشتراك لأول مرة)
    </div>

    <div class="upgrade-layout" style="grid-template-columns: 1.55fr .95fr;">
        <div class="plans-grid" id="plans-grid">
            @foreach($tiers as $plan)
                <div class="plan-card {{ !empty($plan['highlight']) ? 'featured' : '' }}">
                    <div class="plan-top">
                        <div class="plan-name">{{ $plan['name'] }}</div>
                        @if(!empty($plan['tag']))
                            <span class="plan-tag">{{ $plan['tag'] }}</span>
                        @endif
                    </div>
                    <div class="plan-price">{{ $plan['price'] }}</div>
                    <ul class="plan-list">
                        @foreach(($plan['features'] ?? []) as $item)
                            <li>✅ {{ $item }}</li>
                        @endforeach
                    </ul>
                    <div class="plan-actions">
                        <button type="button" class="pick-btn" data-plan-name="{{ $plan['name'] }}" data-plan-price="{{ $plan['price'] }}">اختيار هذه الباقة</button>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="request-stack">
            <aside class="request-panel" id="upgrade-request-panel">
                <div class="request-head">
                    <h2 class="request-title">طلب خدمة</h2>
                </div>
                <div class="request-body">
                    <form method="POST" action="{{ route('upgrade.request') }}">
                        @csrf
                        <input type="hidden" name="request_type" value="service">

                        <div class="form-group">
                            <label class="form-label">الباقة المختارة</label>
                            <input id="plan_name" type="text" name="plan_name" class="form-input" value="{{ old('plan_name') }}" required readonly>
                            @error('plan_name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">السعر</label>
                            <input id="plan_price" type="text" name="plan_price" class="form-input" value="{{ old('plan_price') }}" required readonly>
                            @error('plan_price')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="submit-btn">إرسال طلب الخدمة</button>
                    </form>
                </div>
            </aside>

            <aside class="request-panel">
                <div class="request-head">
                    <h2 class="request-title">طلب تحسين</h2>
                </div>
                <div class="request-body">
                    <form method="POST" action="{{ route('upgrade.request') }}">
                        @csrf
                        <input type="hidden" name="request_type" value="improvement">

                        <div class="form-group">
                            <label class="form-label">اكتب المطلوب</label>
                            <textarea name="message" class="form-textarea" placeholder="اكتب التحسين المطلوب بشكل واضح...">{{ old('message') }}</textarea>
                            @error('message')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="submit-btn">إرسال طلب التحسين</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
<script>
// ضبط ارتفاع صناديق الباقات ليكون موحداً
document.addEventListener('DOMContentLoaded', function () {
    function setEqualHeight() {
        var cards = document.querySelectorAll('.plan-card');
        var max = 0;
        cards.forEach(function(card){
            card.style.height = 'auto';
            if(card.offsetHeight > max) max = card.offsetHeight;
        });
        cards.forEach(function(card){ card.style.height = max + 'px'; });
    }
    setEqualHeight();
    window.addEventListener('resize', setEqualHeight);
});
</script>

    <div class="requests-table-card">
        <div class="requests-table-head">الطلبات المحفوظة</div>
        <div style="overflow:auto;">
            <table class="requests-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>النوع</th>
                        <th>التفاصيل</th>
                        <th>الحالة</th>
                        <th>الطالب</th>
                        <th>التاريخ</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td>{{ $req->id }}</td>
                            <td>
                                <span class="badge-mini {{ $req->request_type === 'service' ? 'badge-type-service' : 'badge-type-improvement' }}">
                                    {{ $typeLabels[$req->request_type] ?? $req->request_type }}
                                </span>
                            </td>
                            <td>
                                @if($req->request_type === 'service')
                                    <strong>{{ $req->plan_name }}</strong><br>
                                    <span style="color:#64748b;">{{ $req->plan_price }}</span>
                                @else
                                    {{ \Illuminate\Support\Str::limit($req->message, 120) }}
                                @endif
                            </td>
                            <td><span class="badge-mini badge-status">{{ $statusLabels[$req->status] ?? $req->status }}</span></td>
                            <td>{{ $req->user->name ?? 'مستخدم محذوف' }}</td>
                            <td>{{ $req->created_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#64748b; font-weight:800;">لا توجد طلبات محفوظة حالياً.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const planNameInput = document.getElementById('plan_name');
        const planPriceInput = document.getElementById('plan_price');
        const requestPanel = document.getElementById('upgrade-request-panel');

        document.querySelectorAll('.pick-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const name = btn.getAttribute('data-plan-name') || '';
                const price = btn.getAttribute('data-plan-price') || '';

                if (planNameInput) planNameInput.value = name;
                if (planPriceInput) planPriceInput.value = price;

                if (requestPanel) {
                    requestPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
</script>
@endsection
