@extends('layouts.app')

@section('content')
<script src="{{ asset('libs/apexcharts/apexcharts.min.js') }}"></script>

<style>
    .db-title { font-size:22px; color:#1e293b; font-weight:900; margin-bottom:3px; }
    .db-sub { font-size:13px; color:#64748b; font-weight:700; margin-bottom:22px; }

    .kpi-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:18px; }
    .kpi-card { background:#fff; border-radius:14px; padding:18px 20px; border:1px solid #e2e8f0; box-shadow:0 2px 8px rgba(0,0,0,.03); display:flex; justify-content:space-between; align-items:center; transition:.25s; cursor:default; }
    .kpi-card:hover { transform:translateY(-4px); box-shadow:0 8px 22px rgba(0,0,0,.08); }
    .kpi-card.red   { border-top:4px solid #ef4444; }
    .kpi-card.orange{ border-top:4px solid #f97316; }
    .kpi-card.blue  { border-top:4px solid #3b82f6; }
    .kpi-card.green { border-top:4px solid #10b981; }
    .kpi-card.purple{ border-top:4px solid #8b5cf6; }
    .kpi-card.rose  { border-top:4px solid #f43f5e; }
    .kpi-card.amber { border-top:4px solid #f59e0b; }
    .kpi-label { font-size:12px; color:#64748b; font-weight:700; margin-bottom:6px; }
    .kpi-val   { font-size:30px; font-weight:900; color:#0f172a; line-height:1; }
    .kpi-icon  { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .kpi-icon svg { width:22px; height:22px; }

    .box { background:#fff; border-radius:14px; padding:18px 20px; border:1px solid #e2e8f0; box-shadow:0 2px 8px rgba(0,0,0,.03); }
    .box-title { font-size:15px; font-weight:900; color:#0f172a; margin-bottom:14px; display:flex; justify-content:space-between; align-items:center; }
    .box-title a { font-size:12px; color:#64748b; font-weight:700; text-decoration:none; }
    .box-title a:hover { color:#b32025; }

    .grid-2   { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px; }
    .grid-map { display:grid; grid-template-columns:2fr 1fr; gap:16px; }

    .li-row { display:flex; justify-content:space-between; align-items:flex-start; padding:10px 8px; border-bottom:1px solid #f1f5f9; gap:10px; }
    .li-row:last-child { border-bottom:none; }
    .li-row:hover { background:#f8fafc; border-radius:8px; }
    .li-title { font-size:13px; font-weight:800; color:#0f172a; margin-bottom:3px; }
    .li-sub { font-size:11px; color:#64748b; font-weight:700; }

    .badge { border-radius:999px; padding:3px 9px; font-size:11px; font-weight:900; white-space:nowrap; }
    .badge.done     { background:#dcfce7; color:#166534; }
    .badge.progress { background:#dbeafe; color:#1d4ed8; }
    .badge.pending  { background:#fef9c3; color:#854d0e; }
    .badge.urgent   { background:#fee2e2; color:#991b1b; }

    .eng-row { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
    .eng-name { font-size:12px; font-weight:800; color:#0f172a; min-width:90px; max-width:110px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .progress-bar-wrap { flex:1; background:#f1f5f9; border-radius:999px; height:10px; overflow:hidden; }
    .progress-bar-fill { height:100%; border-radius:999px; background:linear-gradient(90deg,#b32025,#ef4444); }
    .eng-pct { font-size:11px; font-weight:900; color:#475569; min-width:38px; text-align:left; }

    .tracking-map { width:100%; height:390px; min-height:390px; border-radius:12px; border:1px solid #e2e8f0; display:block; }
    .grid-map { display:grid; grid-template-columns:2fr 1fr; gap:16px; align-items:start; }
    .tracking-badge { border-radius:999px; padding:4px 9px; font-size:11px; font-weight:900; white-space:nowrap; }
    .tracking-badge.active     { background:#dcfce7; color:#166534; }
    .tracking-badge.stale      { background:#fff7ed; color:#9a3412; }
    .tracking-badge.disabled,.tracking-badge.denied,.tracking-badge.unavailable,.tracking-badge.error,.tracking-badge.unknown { background:#fee2e2; color:#991b1b; }
    .tracking-item { border:1px solid #e2e8f0; border-radius:10px; padding:10px; margin-bottom:8px; display:flex; justify-content:space-between; align-items:flex-start; gap:10px; }
    .tracking-item h5 { margin:0 0 3px; font-size:13px; font-weight:900; color:#0f172a; }
    .tracking-item p  { margin:0; font-size:11px; color:#64748b; font-weight:700; }

    .ml-row { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:8px; }
    .ml-item { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:800; color:#475569; }
    .ml-dot  { width:11px; height:11px; border-radius:50%; flex-shrink:0; }

    .c-stat-row { display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px solid #f1f5f9; }
    .c-stat-row:last-child { border-bottom:none; }

    @media(max-width:1100px) { .kpi-grid { grid-template-columns:repeat(2,1fr); } }
    @media(max-width:900px)  { .grid-2,.grid-map { grid-template-columns:1fr; } }
    @media(max-width:600px)  { .kpi-grid { grid-template-columns:1fr 1fr; gap:10px; } .kpi-val { font-size:22px; } }
</style>

<h1 class="db-title">مرحباً، مدير الصيانة 👋</h1>
<p class="db-sub">{{ \Carbon\Carbon::now()->translatedFormat('l، j F Y') }}</p>

{{-- ══ KPI الأساسية ══ --}}
<div class="kpi-grid">
    <div class="kpi-card red">
        <div><div class="kpi-label">إجمالي العملاء</div><div class="kpi-val">{{ $customersCount }}</div></div>
        <div class="kpi-icon" style="background:#fef2f2;"><svg fill="none" viewBox="0 0 24 24" stroke="#ef4444" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
    </div>
    <div class="kpi-card orange">
        <div><div class="kpi-label">المواقع المسجلة</div><div class="kpi-val">{{ $sitesCount }}</div></div>
        <div class="kpi-icon" style="background:#fff7ed;"><svg fill="none" viewBox="0 0 24 24" stroke="#f97316" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
    </div>
    <div class="kpi-card blue">
        <div><div class="kpi-label">إجمالي الزيارات</div><div class="kpi-val">{{ $totalVisits }}</div></div>
        <div class="kpi-icon" style="background:#eff6ff;"><svg fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
    </div>
    <div class="kpi-card green">
        <div><div class="kpi-label">العقود السارية</div><div class="kpi-val">{{ $activeContracts }}</div></div>
        <div class="kpi-icon" style="background:#f0fdf4;"><svg fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
    </div>
</div>

{{-- ══ KPI المهام ══ --}}
<div class="kpi-grid" style="margin-bottom:20px;">
    <div class="kpi-card purple">
        <div><div class="kpi-label">إجمالي المهام</div><div class="kpi-val">{{ $taskStats['total'] }}</div></div>
        <div class="kpi-icon" style="background:#f5f3ff;"><svg fill="none" viewBox="0 0 24 24" stroke="#8b5cf6" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg></div>
    </div>
    <div class="kpi-card green">
        <div><div class="kpi-label">مهام مكتملة</div><div class="kpi-val">{{ $taskStats['done'] }}</div></div>
        <div class="kpi-icon" style="background:#f0fdf4;"><svg fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></div>
    </div>
    <div class="kpi-card blue">
        <div><div class="kpi-label">قيد التنفيذ</div><div class="kpi-val">{{ $taskStats['progress'] }}</div></div>
        <div class="kpi-icon" style="background:#eff6ff;"><svg fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div>
    </div>
    <div class="kpi-card rose">
        <div><div class="kpi-label">عاجلة مفتوحة</div><div class="kpi-val">{{ $taskStats['urgent'] }}</div></div>
        <div class="kpi-icon" style="background:#fff1f2;"><svg fill="none" viewBox="0 0 24 24" stroke="#f43f5e" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg></div>
    </div>
</div>

{{-- ══ حالة العقود ══ --}}
<div class="kpi-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:18px;">
    <div class="kpi-card green">
        <div><div class="kpi-label">عقود سارية</div><div class="kpi-val">{{ $contractStats['active'] }}</div></div>
        <div class="kpi-icon" style="background:#f0fdf4;"><svg fill="none" viewBox="0 0 24 24" stroke="#10b981" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
    <div class="kpi-card amber">
        <div><div class="kpi-label">تنتهي خلال شهر</div><div class="kpi-val">{{ $contractStats['expiring'] }}</div></div>
        <div class="kpi-icon" style="background:#fffbeb;"><svg fill="none" viewBox="0 0 24 24" stroke="#f59e0b" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
    <div class="kpi-card rose">
        <div><div class="kpi-label">عقود منتهية</div><div class="kpi-val">{{ $contractStats['expired'] }}</div></div>
        <div class="kpi-icon" style="background:#fff1f2;"><svg fill="none" viewBox="0 0 24 24" stroke="#f43f5e" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
    </div>
    <div class="kpi-card blue">
        <div><div class="kpi-label">جديدة (آخر شهر)</div><div class="kpi-val">{{ $contractStats['new'] }}</div></div>
        <div class="kpi-icon" style="background:#eff6ff;"><svg fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg></div>
    </div>
</div>

{{-- ══ توزيع العقود + رسم أسبوعي ══ --}}
<div class="grid-2" style="margin-bottom:16px;">
    <div class="box">
        <div class="box-title">توزيع العقود</div>
        <div id="contractsDonutChart"></div>
    </div>

    <div class="box">
        <div class="box-title">إنجاز المهام (آخر 7 أيام)</div>
        <div id="weeklyTaskChart"></div>
    </div>
</div>

{{-- ══ إنجاز المهندسين + آخر المكتملة ══ --}}
<div class="grid-2" style="margin-bottom:16px;">
    <div class="box">
        <div class="box-title">إنجاز المهندسين (نسبة الإتمام)</div>
        @forelse($engineerStats as $eng)
        @php $pct = $eng->tasks_total > 0 ? round($eng->tasks_done / $eng->tasks_total * 100) : 0; @endphp
        <div class="eng-row">
            <span class="eng-name" title="{{ $eng->name }}">{{ $eng->name }}</span>
            <div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:{{ $pct }}%"></div></div>
            <span class="eng-pct">{{ $pct }}%</span>
        </div>
        @empty
        <p style="text-align:center;color:#94a3b8;padding:20px;font-size:13px;">لا يوجد مهندسون.</p>
        @endforelse
    </div>

    <div class="box">
        <div class="box-title">
            آخر المهام المكتملة
            <a href="{{ route('tasks.index') }}">عرض الكل ›</a>
        </div>
        @forelse($recentDoneTasks as $t)
        <div class="li-row">
            <div>
                <div class="li-title">{{ $t->title ?? 'مهمة #'.$t->id }}</div>
                <div class="li-sub">{{ $t->engineer?->name ?? '—' }} · {{ $t->completed_at?->diffForHumans() ?? '—' }}</div>
            </div>
            <span class="badge done">مكتملة</span>
        </div>
        @empty
        <p style="text-align:center;color:#94a3b8;padding:20px;font-size:13px;">لا توجد مهام مكتملة بعد.</p>
        @endforelse
    </div>
</div>

{{-- ══ الزيارات + الرسم الدائري للعقود ══ --}}
<div class="grid-2" style="margin-bottom:16px;">
    <div class="box">
        <div class="box-title">
            الزيارات القادمة
            <a href="{{ route('visits.index') }}">عرض الكل ›</a>
        </div>
        @forelse($upcomingVisits as $v)
        <div class="li-row">
            <div>
                <div class="li-title">{{ $v->site?->customer?->name ?? 'غير محدد' }}</div>
                <div class="li-sub">{{ $v->site?->site_name ?? 'موقع محذوف' }}</div>
            </div>
            <span style="font-size:12px;color:#64748b;font-weight:700;" dir="ltr">{{ \Carbon\Carbon::parse($v->scheduled_date)->format('Y-m-d') }}</span>
        </div>
        @empty
        <p style="text-align:center;color:#94a3b8;padding:20px;font-size:13px;">لا توجد زيارات قادمة.</p>
        @endforelse
    </div>

    <div class="box">
        <div class="box-title">
            المهام العاجلة المفتوحة
            <a href="{{ route('tasks.index') }}">عرض الكل ›</a>
        </div>
        @forelse($urgentTasks as $t)
        <div class="li-row">
            <div>
                <div class="li-title">{{ $t->title ?? 'مهمة #'.$t->id }}</div>
                <div class="li-sub">{{ $t->engineer?->name ?? '—' }} · {{ $t->site?->site_name ?? '—' }}</div>
            </div>
            <span class="badge urgent">عاجلة</span>
        </div>
        @empty
        <p style="text-align:center;color:#94a3b8;padding:20px;font-size:13px;">لا توجد مهام عاجلة 🎉</p>
        @endforelse
    </div>
</div>

{{-- ══ الرسم الشهري ══ --}}
<div class="box" style="margin-bottom:16px;">
    <div class="box-title">الزيارات المكتملة والعقود الجديدة شهرياً ({{ \Carbon\Carbon::now()->year }})</div>
    <div id="monthlyBarChart"></div>
</div>

<script>
// رسم أسبوعي للمهام
new ApexCharts(document.querySelector('#weeklyTaskChart'), {
    series: [{ name: 'مهام مكتملة', data: @json($weeklyTasksDone) }],
    chart: { type: 'area', height: 220, toolbar: { show: false }, fontFamily: 'inherit' },
    colors: ['#b32025'],
    stroke: { curve: 'smooth', width: 3 },
    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05 } },
    xaxis: { categories: @json($weeklyLabels) },
    grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
    dataLabels: { enabled: false },
    tooltip: { y: { formatter: v => v + ' مهمة' } }
}).render();

// رسم شهري
new ApexCharts(document.querySelector('#monthlyBarChart'), {
    series: [
        { name: 'الزيارات المكتملة', data: @json($visitsData) },
        { name: 'العقود الجديدة',    data: @json($contractsData) }
    ],
    chart: { type: 'bar', height: 280, toolbar: { show: false }, fontFamily: 'inherit' },
    colors: ['#b32025', '#f59e0b'],
    plotOptions: { bar: { horizontal: false, columnWidth: '50%', borderRadius: 6, borderRadiusApplication: 'end' } },
    xaxis: { categories: ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'] },
    grid: { borderColor: '#f1f5f9', strokeDashArray: 4 },
    dataLabels: { enabled: false },
    legend: { position: 'top' }
}).render();

// رسم دائري العقود
new ApexCharts(document.querySelector('#contractsDonutChart'), {
    series: [{{ $contractStats['active'] }}, {{ $contractStats['expiring'] }}, {{ $contractStats['expired'] }}, {{ $contractStats['new'] }}],
    labels: ['سارية','تنتهي قريباً','منتهية','جديدة'],
    chart: { type: 'donut', height: 200, fontFamily: 'inherit' },
    colors: ['#10b981','#f59e0b','#ef4444','#3b82f6'],
    plotOptions: { pie: { donut: { size: '70%', labels: { show: true, total: { show: true, label: 'الإجمالي' } } } } },
    dataLabels: { enabled: false },
    legend: { position: 'bottom', fontSize: '11px' }
}).render();

</script>
@endsection
