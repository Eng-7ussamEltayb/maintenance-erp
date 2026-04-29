@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .map-page-title { font-size: 24px; color: #1e293b; font-weight: 900; margin-bottom: 8px; }
    .map-page-sub { color: #64748b; font-size: 13px; font-weight: 700; margin-bottom: 14px; }
    .map-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:14px; box-shadow:0 2px 10px rgba(0,0,0,.03); }
    .map-wrap { display:grid; grid-template-columns: 2fr 1fr; gap:14px; }
    .engineers-map { width:100%; height:580px; border-radius:10px; border:1px solid #e2e8f0; }
    .sidebar-panel { height:580px; min-height:580px; display:flex; flex-direction:column; overflow:hidden; }
    .engineers-list { overflow:auto; }
    .list-scroll { flex:1; min-height:0; border:1px solid #e2e8f0; border-radius:10px; padding:8px; background:#fcfdff; }
    .eng-item { border:1px solid #e2e8f0; border-radius:10px; padding:10px; margin-bottom:8px; display:flex; justify-content:space-between; gap:10px; align-items:flex-start; }
    .eng-item, .site-item { cursor:pointer; }
    .eng-item h6 { margin:0 0 4px; font-size:13px; font-weight:900; color:#0f172a; }
    .eng-item p { margin:0; font-size:11px; color:#64748b; font-weight:700; }
    .eng-item .inside-ok { color:#166534; background:#dcfce7; border:1px solid #bbf7d0; border-radius:8px; padding:3px 8px; margin-top:6px; display:inline-block; font-size:11px; }
    .eng-item .inside-near { color:#9a3412; background:#fff7ed; border:1px solid #fed7aa; border-radius:8px; padding:3px 8px; margin-top:6px; display:inline-block; font-size:11px; }
    .badge-status { border-radius:999px; padding:4px 8px; font-size:11px; font-weight:900; white-space:nowrap; }
    .badge-status.active { background:#dcfce7; color:#166534; }
    .badge-status.stale { background:#fff7ed; color:#9a3412; }
    .badge-status.disabled, .badge-status.denied, .badge-status.unavailable, .badge-status.error, .badge-status.unknown { background:#fee2e2; color:#991b1b; }
    .notice { background:#fffbeb; border:1px solid #fde68a; color:#92400e; border-radius:10px; padding:10px 12px; font-size:12px; font-weight:800; margin-bottom:10px; }
    .map-controls { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:10px; align-items:center; }
    .map-toggle-btn { display:inline-flex; align-items:center; gap:6px; border-radius:999px; padding:6px 14px; font-size:12px; font-weight:900; border:2px solid transparent; cursor:pointer; transition:.2s; user-select:none; }
    .map-toggle-btn.eng { background:#dcfce7; color:#166534; border-color:#bbf7d0; }
    .map-toggle-btn.eng.off { background:#f1f5f9; color:#94a3b8; border-color:#e2e8f0; }
    .map-toggle-btn.sites { background:#dbeafe; color:#1d4ed8; border-color:#bfdbfe; }
    .map-toggle-btn.sites.off { background:#f1f5f9; color:#94a3b8; border-color:#e2e8f0; }
    .legend { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:8px; }
    .legend-item { display:inline-flex; align-items:center; gap:5px; font-size:11px; font-weight:800; color:#475569; }
    .legend-dot { width:12px; height:12px; border-radius:50%; display:inline-block; }
    .tab-btns { display:flex; gap:6px; margin-bottom:10px; }
    .tab-btn { flex:1; padding:7px; border-radius:10px; border:1px solid #e2e8f0; background:#f8fafc; font-size:12px; font-weight:900; cursor:pointer; color:#475569; transition:.2s; }
    .tab-btn.active { background:#1e293b; color:#fff; border-color:#1e293b; }
    .site-item { border:1px solid #e2e8f0; border-radius:10px; padding:10px; margin-bottom:8px; display:flex; justify-content:space-between; gap:10px; align-items:flex-start; }
    .site-item h6 { margin:0 0 3px; font-size:13px; font-weight:900; color:#0f172a; }
    .site-item p { margin:0; font-size:11px; color:#64748b; font-weight:700; }
    .badge-contract { border-radius:999px; padding:4px 8px; font-size:11px; font-weight:900; white-space:nowrap; }
    .badge-contract.active { background:#dbeafe; color:#1d4ed8; }
    .badge-contract.expiring { background:#fff7ed; color:#9a3412; }
    .badge-contract.expired { background:#fee2e2; color:#991b1b; }
    .badge-contract.custom { background:#ede9fe; color:#5b21b6; }
    .badge-contract.unknown { background:#f1f5f9; color:#64748b; }
    .search-box { width:100%; border:1px solid #cbd5e1; border-radius:10px; padding:9px 11px; font-size:12px; font-weight:700; color:#1e293b; background:#fff; margin-bottom:10px; outline:none; }
    .search-box:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.12); }
    .loc-form { border:1px solid #e2e8f0; border-radius:10px; margin-bottom:10px; background:#f8fafc; overflow:hidden; }
    .loc-summary { list-style:none; cursor:pointer; font-size:12px; font-weight:900; color:#0f172a; padding:10px 12px; background:#f1f5f9; border-bottom:1px solid #e2e8f0; }
    .loc-summary::-webkit-details-marker { display:none; }
    .loc-summary::before { content:'▸'; margin-left:6px; color:#64748b; }
    .loc-form[open] .loc-summary::before { content:'▾'; }
    .loc-body { padding:10px; }
    .loc-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px; }
    .loc-grid-1 { display:grid; grid-template-columns:1fr; gap:8px; margin-bottom:8px; }
    .loc-input, .loc-select { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:7px 9px; font-size:12px; font-weight:700; color:#0f172a; background:#fff; }
    .loc-actions { display:flex; flex-wrap:wrap; gap:6px; }
    .btn-mini { border:1px solid #cbd5e1; background:#fff; color:#1e293b; border-radius:8px; padding:6px 10px; font-size:11px; font-weight:900; cursor:pointer; }
    .btn-mini.primary { background:#1d4ed8; border-color:#1d4ed8; color:#fff; }
    .btn-mini.active { background:#dcfce7; border-color:#86efac; color:#166534; }
    .btn-mini.danger { background:#fee2e2; border-color:#fecaca; color:#991b1b; }
    .loc-hint { margin-top:6px; font-size:11px; font-weight:800; color:#64748b; }
    .map-open-link { display:inline-flex; align-items:center; gap:5px; margin-top:6px; font-size:11px; font-weight:900; color:#2563eb; text-decoration:none; }
    .site-actions { margin-top:8px; display:flex; gap:6px; flex-wrap:wrap; }

    @media (max-width: 992px) {
        .map-wrap { grid-template-columns: 1fr; }
        .engineers-map { height:420px; }
        .sidebar-panel { height:auto; min-height:unset; }
        .list-scroll { max-height:340px; }
    }
</style>

<div dir="rtl">
    <h1 class="map-page-title">خريطة المهندسين</h1>
    <p class="map-page-sub">متابعة الموقع الحالي للمهندسين بشكل مباشر.</p>

    @if(!$trackingEnabled)
        <div class="map-card" style="margin-bottom:12px;">
            <div class="notice">ميزة تتبع المهندسين غير مفعلة أو تحتاج تشغيل الترحيلات. فعّلها من الإعدادات بعد تنفيذ: <b>php artisan migrate</b>. &mdash; سيتم عرض مواقع العملاء فقط.</div>
        </div>
    @endif

        <div class="map-card">
            <div class="map-controls">
                <button id="toggleEngineers" class="map-toggle-btn eng" onclick="toggleLayer('engineers')">
                    <span style="width:10px;height:10px;border-radius:50%;background:#16a34a;display:inline-block"></span>
                    إظهار المهندسين
                </button>
                <button id="toggleSites" class="map-toggle-btn sites" onclick="toggleLayer('sites')">
                    <span style="width:10px;height:10px;border-radius:50%;background:#2563eb;display:inline-block"></span>
                    إظهار مواقع العملاء ({{ count($sitesMapData) }})
                </button>
            </div>

            <div class="legend">
                <span class="legend-item"><span class="legend-dot" style="background:#16a34a"></span> مهندس نشط</span>
                <span class="legend-item"><span class="legend-dot" style="background:#ea580c"></span> تحديث متأخر</span>
                <span class="legend-item"><span class="legend-dot" style="background:#dc2626"></span> مهندس متوقف</span>
                <span class="legend-item"><span class="legend-dot" style="background:#2563eb;border:2px solid #1d4ed8"></span> موقع عميل (نشط)</span>
                <span class="legend-item"><span class="legend-dot" style="background:#f59e0b;border:2px solid #d97706"></span> ينتهي قريباً</span>
                <span class="legend-item"><span class="legend-dot" style="background:#94a3b8;border:2px solid #64748b"></span> منتهي</span>
                <span class="legend-item"><span class="legend-dot" style="background:#7c3aed;border:2px solid #5b21b6"></span> موقع ثابت مخصص</span>
            </div>

            <div class="map-wrap">
                <div id="engineersMap" class="engineers-map"></div>
                <div class="sidebar-panel">
                    <details class="loc-form" id="customLocDetails">
                        <summary class="loc-summary">إضافة موقع ثابت مباشر</summary>
                        <div class="loc-body">
                            <div class="loc-grid">
                                <input id="customLocName" class="loc-input" type="text" placeholder="اسم الموقع (مثال: سكن الشركة)" />
                                <select id="customLocIcon" class="loc-select">
                                    <option value="house">🏠 سكن</option>
                                    <option value="office">🏢 مكتب</option>
                                    <option value="warehouse">🏬 مستودع</option>
                                    <option value="camp">🏕️ مخيم / موقع ميداني</option>
                                    <option value="service">🛠️ خدمة</option>
                                    <option value="pin">📍 عام</option>
                                </select>
                            </div>
                            <div class="loc-grid-1">
                                <input id="customMapsLink" class="loc-input" type="text" placeholder="الصق رابط خرائط Google هنا" dir="ltr" />
                            </div>
                            <div class="loc-actions">
                                <button type="button" id="pickFromMapBtn" class="btn-mini">تحديد من الخريطة</button>
                                <button type="button" id="useMyLocationBtn" class="btn-mini">استخدام موقعي الحالي</button>
                                <button type="button" id="saveCustomLocBtn" class="btn-mini primary">حفظ الموقع</button>
                            </div>
                            <div id="customLocHint" class="loc-hint">أدخل الاسم والشكل، ثم الصق الرابط أو اجلبه من الخريطة.</div>
                        </div>
                    </details>

                    <input id="sidebarSearch" class="search-box" type="text" placeholder="بحث فوري في المهندسين ومواقع العملاء..." autocomplete="off" />

                    <div class="tab-btns">
                        <button class="tab-btn active" id="tabEngBtn" onclick="switchTab('engineers')">المهندسون</button>
                        <button class="tab-btn" id="tabSitesBtn" onclick="switchTab('sites')">مواقع العملاء</button>
                    </div>
                    <div id="engineersList" class="engineers-list list-scroll"></div>
                    <div id="sitesList" class="engineers-list list-scroll" style="display:none;"></div>
                </div>
            </div>
        </div>
</div>

<script>
(function () {
    const statusLabel = {
        active: 'نشط', stale: 'تحديث متأخر', denied: 'رفض الموقع', disabled: 'الموقع مغلق', unavailable: 'غير متاح', error: 'خطأ', unknown: 'غير معروف'
    };
    const contractLabel = { active: 'نشط', expiring: 'ينتهي قريباً', expired: 'منتهي', unknown: 'غير محدد', custom: 'موقع ثابت' };
    const iconEmoji = { pin: '📍', house: '🏠', office: '🏢', warehouse: '🏬', camp: '🏕️', service: '🛠️' };
    const endpoint = "{{ route('dashboard.engineers.locations') }}";
    const storeLocationEndpoint = "{{ route('engineers.map.locations.store') }}";
    const deleteLocationEndpointTemplate = "{{ route('engineers.map.locations.destroy', ['location' => '__ID__']) }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    const initial = @json($engineerTrackingData ?? []);
    let sitesData = @json($sitesMapData ?? []);
    const trackingEnabled = {{ $trackingEnabled ? 'true' : 'false' }};

    if (!trackingEnabled) {
        const btn = document.getElementById('toggleEngineers');
        if (btn) btn.style.display = 'none';
        const tabEng = document.getElementById('tabEngBtn');
        const engList = document.getElementById('engineersList');
        if (tabEng) tabEng.style.display = 'none';
        if (engList) engList.style.display = 'none';
        switchTabInit();
    }

    const map = L.map('engineersMap').setView([24.7136, 46.6753], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let engMarkers = [];
    let siteMarkers = [];
    let engMarkerById = {};
    let siteMarkerByKey = {};
    let layerVisible = { engineers: true, sites: true };
    let currentTab = 'engineers';
    let searchTerm = '';
    let lastEngData = initial;
    let pickMode = false;
    let pickPreviewMarker = null;

    function cls(status) {
        return ['active','stale','denied','disabled','unavailable','error','unknown'].includes(status) ? status : 'unknown';
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, ch => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' }[ch]));
    }

    function mapsLinkByCoords(lat, lng) {
        return `https://www.google.com/maps?q=${lat},${lng}`;
    }

    function haversineKm(lat1, lng1, lat2, lng2) {
        const R = 6371, toRad = x => x * Math.PI / 180;
        const dLat = toRad(lat2 - lat1), dLng = toRad(lng2 - lng1);
        const a = Math.sin(dLat/2)**2 + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function customPoints() {
        return sitesData.filter(s => s.site_type === 'custom');
    }

    function nearestCustomLocation(eng) {
        const points = customPoints();
        if (typeof eng.latitude !== 'number' || !points.length) return null;
        let best = null, bestDist = Infinity;
        points.forEach(s => {
            const d = haversineKm(eng.latitude, eng.longitude, s.latitude, s.longitude);
            if (d < bestDist) { bestDist = d; best = s; }
        });
        return best ? { site: best, dist: bestDist } : null;
    }

    function focusOnMap(lat, lng, marker) {
        map.setView([lat, lng], 16, { animate: true });
        if (marker) marker.openPopup();
    }

    function makePin(fill, stroke) {
        return L.divIcon({
            className: '',
            html: `<svg width="22" height="28" viewBox="0 0 22 28" xmlns="http://www.w3.org/2000/svg"><path d="M11 0C5 0 0 5 0 11c0 8 11 17 11 17S22 19 22 11C22 5 17 0 11 0z" fill="${fill}" stroke="${stroke}" stroke-width="1.5"/><circle cx="11" cy="11" r="4" fill="white"/></svg>`,
            iconSize: [22, 28], iconAnchor: [11, 28], popupAnchor: [0, -28]
        });
    }

    function makeCustomIcon(iconKey) {
        const emoji = iconEmoji[iconKey] || '📍';
        return L.divIcon({
            className: '',
            html: `<div style="width:28px;height:28px;background:#ede9fe;border:2px solid #7c3aed;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;">${emoji}</div>`,
            iconSize: [28, 28], iconAnchor: [14, 14], popupAnchor: [0, -16]
        });
    }

    function filteredEngineers(engineers) {
        const q = searchTerm.trim().toLowerCase();
        if (!q) return engineers;
        return engineers.filter(e =>
            String(e.name || '').toLowerCase().includes(q)
            || String(e.phone || '').toLowerCase().includes(q)
            || String(statusLabel[e.status] || '').toLowerCase().includes(q)
        );
    }

    function filteredSites() {
        const q = searchTerm.trim().toLowerCase();
        if (!q) return sitesData;
        return sitesData.filter(s =>
            String(s.name || '').toLowerCase().includes(q)
            || String(s.customer || '').toLowerCase().includes(q)
            || String(contractLabel[s.contract_status] || '').toLowerCase().includes(q)
        );
    }

    function renderEngList(engineers) {
        const list = document.getElementById('engineersList');
        const rows = filteredEngineers(engineers);

        if (!rows.length) {
            list.innerHTML = '<div class="notice" style="margin:0;">لا توجد نتائج مطابقة في المهندسين.</div>';
            return;
        }

        list.innerHTML = rows.map(e => {
            const near = e.status === 'active' ? nearestCustomLocation(e) : null;
            const inFixed = near && near.dist <= 0.2;
            const nearHtml = near
                ? `<div class="${inFixed ? 'inside-ok' : 'inside-near'}">${inFixed ? '✅' : '📍'} ${inFixed ? 'داخل' : 'أقرب'} ${escapeHtml(near.site.name)} (${near.dist < 1 ? Math.round(near.dist*1000)+' م' : near.dist.toFixed(1)+' كم'})</div>`
                : '';
            const hasCoords = typeof e.latitude === 'number' && typeof e.longitude === 'number';
            const mapsLink = hasCoords ? mapsLinkByCoords(e.latitude, e.longitude) : '#';

            return `<div class="eng-item" data-eng-id="${e.id}">
                <div>
                    <h6>${escapeHtml(e.name)}</h6>
                    <p>${escapeHtml(e.phone || 'بدون رقم')}</p>
                    <p>آخر تحديث: ${escapeHtml(e.last_location_human || 'غير متاح')}</p>
                    ${nearHtml}
                    ${hasCoords ? `<a class="map-open-link" href="${mapsLink}" target="_blank" rel="noopener">🗺️ فتح في خرائط Google</a>` : ''}
                </div>
                <span class="badge-status ${cls(e.status)}">${escapeHtml(statusLabel[e.status] || statusLabel.unknown)}</span>
            </div>`;
        }).join('');
    }

    function renderSitesList() {
        const list = document.getElementById('sitesList');
        const rows = filteredSites();

        if (!rows.length) {
            list.innerHTML = '<div class="notice" style="margin:0;">لا توجد نتائج مطابقة في المواقع.</div>';
            return;
        }

        list.innerHTML = rows.map(s => {
            const isCustom = s.site_type === 'custom';
            const icon = iconEmoji[s.icon] || '📍';
            const key = escapeHtml(s.key || `site-${s.id}`);
            return `
                <div class="site-item" data-site-key="${key}">
                    <div>
                        <h6>${isCustom ? `${icon} ` : ''}${escapeHtml(s.name)}</h6>
                        <p>${escapeHtml(s.customer || '')}</p>
                        ${s.contract_end ? `<p>ينتهي: ${escapeHtml(s.contract_end)}</p>` : ''}
                        <a class="map-open-link" href="${escapeHtml(s.maps_link || mapsLinkByCoords(s.latitude, s.longitude))}" target="_blank" rel="noopener">🗺️ فتح في خرائط Google</a>
                        ${isCustom ? `<div class="site-actions"><button type="button" class="btn-mini danger delete-custom-site" data-location-id="${s.id}">حذف الموقع</button></div>` : ''}
                    </div>
                    <span class="badge-contract ${escapeHtml(s.contract_status || 'unknown')}">${escapeHtml(contractLabel[s.contract_status] || '')}</span>
                </div>`;
        }).join('');
    }

    function renderEngMarkers(engineers) {
        engMarkers.forEach(m => map.removeLayer(m));
        engMarkers = [];
        engMarkerById = {};
        if (!layerVisible.engineers) return;

        engineers.forEach(e => {
            if (typeof e.latitude !== 'number' || typeof e.longitude !== 'number') return;
            const color = e.status === 'active' ? '#16a34a' : (e.status === 'stale' ? '#ea580c' : '#dc2626');
            const near = e.status === 'active' ? nearestCustomLocation(e) : null;
            const inside = near && near.dist <= 0.2;
            const nearTxt = near
                ? `<br><span style="font-size:11px;color:${inside ? '#166534' : '#9a3412'}">${inside ? 'داخل' : 'أقرب'} ${escapeHtml(near.site.name)} (${near.dist < 1 ? Math.round(near.dist*1000)+' م' : near.dist.toFixed(1)+' كم'})</span>`
                : '';

            const m = L.circleMarker([e.latitude, e.longitude], {
                radius: 9, color, fillColor: color, fillOpacity: .9, weight: 2.5
            }).addTo(map);

            m.bindPopup(`<div style="font-family:Tajawal,sans-serif;min-width:170px;direction:rtl">
                <b style="font-size:13px">${escapeHtml(e.name)}</b><br>
                <span style="font-size:11px;color:#64748b">${escapeHtml(statusLabel[e.status] || '')}</span><br>
                <span style="font-size:11px">${escapeHtml(e.last_location_human || '')}</span>
                ${nearTxt}
                <br><a href="${mapsLinkByCoords(e.latitude, e.longitude)}" target="_blank" rel="noopener" style="font-size:11px;color:#2563eb;">فتح في خرائط Google</a>
            </div>`);

            engMarkers.push(m);
            engMarkerById[String(e.id)] = m;
        });
    }

    function renderSiteMarkers() {
        siteMarkers.forEach(m => map.removeLayer(m));
        siteMarkers = [];
        siteMarkerByKey = {};
        if (!layerVisible.sites) return;

        const siteIcon = makePin('#2563eb', '#1d4ed8');
        const expiringIcon = makePin('#f59e0b', '#d97706');
        const expiredIcon = makePin('#94a3b8', '#64748b');

        sitesData.forEach(s => {
            const isCustom = s.site_type === 'custom';
            const icon = isCustom
                ? makeCustomIcon(s.icon)
                : (s.contract_status === 'expiring' ? expiringIcon : (s.contract_status === 'expired' ? expiredIcon : siteIcon));

            const m = L.marker([s.latitude, s.longitude], { icon }).addTo(map);
            m.bindPopup(`<div style="font-family:Tajawal,sans-serif;min-width:170px;direction:rtl">
                <b style="font-size:13px">${isCustom ? (iconEmoji[s.icon] || '📍') + ' ' : ''}${escapeHtml(s.name)}</b><br>
                <span style="font-size:11px;color:#64748b">${escapeHtml(s.customer || '')}</span><br>
                <span style="font-size:11px;color:${isCustom ? '#5b21b6' : '#1d4ed8'}">${escapeHtml(contractLabel[s.contract_status] || '')}</span>
                ${s.contract_end ? `<br><span style="font-size:11px">ينتهي: ${escapeHtml(s.contract_end)}</span>` : ''}
                <br><a href="${escapeHtml(s.maps_link || mapsLinkByCoords(s.latitude, s.longitude))}" target="_blank" rel="noopener" style="font-size:11px;color:#2563eb;">فتح في خرائط Google</a>
            </div>`);

            const key = String(s.key || `site-${s.id}`);
            siteMarkers.push(m);
            siteMarkerByKey[key] = m;
        });
    }

    function render(engineers) {
        lastEngData = engineers;
        renderEngList(engineers);
        renderSitesList();
        renderEngMarkers(engineers);
        renderSiteMarkers();
    }

    window.toggleLayer = function(layer) {
        layerVisible[layer] = !layerVisible[layer];
        const btn = document.getElementById(layer === 'engineers' ? 'toggleEngineers' : 'toggleSites');
        if (btn) btn.classList.toggle('off', !layerVisible[layer]);
        if (layer === 'engineers') renderEngMarkers(lastEngData);
        else renderSiteMarkers();
    };

    window.switchTab = function(tab) {
        currentTab = tab;
        document.getElementById('engineersList').style.display = tab === 'engineers' ? '' : 'none';
        document.getElementById('sitesList').style.display = tab === 'sites' ? '' : 'none';
        document.getElementById('tabEngBtn').classList.toggle('active', tab === 'engineers');
        document.getElementById('tabSitesBtn').classList.toggle('active', tab === 'sites');
    };

    function switchTabInit() {
        window.switchTab('sites');
    }

    async function refresh() {
        try {
            const res = await fetch(endpoint, { headers: { 'X-Requested-With':'XMLHttpRequest', 'Accept':'application/json' } });
            const json = await res.json();
            if (!res.ok || !json.success) return;
            lastEngData = json.engineers || [];
            renderEngList(lastEngData);
            renderEngMarkers(lastEngData);
        } catch (_) {}
    }

    // click on items => focus on map
    document.getElementById('engineersList').addEventListener('click', function (ev) {
        if (ev.target.closest('a')) return;
        const item = ev.target.closest('[data-eng-id]');
        if (!item) return;

        const id = String(item.getAttribute('data-eng-id'));
        const engineer = lastEngData.find(e => String(e.id) === id);
        if (!engineer || typeof engineer.latitude !== 'number' || typeof engineer.longitude !== 'number') return;
        focusOnMap(engineer.latitude, engineer.longitude, engMarkerById[id]);
    });

    document.getElementById('sitesList').addEventListener('click', function (ev) {
        const delBtn = ev.target.closest('.delete-custom-site');
        if (delBtn) {
            ev.preventDefault();
            ev.stopPropagation();

            const id = Number(delBtn.getAttribute('data-location-id'));
            if (!Number.isFinite(id) || id <= 0) return;

            const target = sitesData.find(s => s.site_type === 'custom' && Number(s.id) === id);
            const targetName = target?.name || 'هذا الموقع';
            if (!window.confirm(`هل تريد حذف ${targetName}؟`)) return;

            delBtn.disabled = true;
            delBtn.textContent = 'جاري الحذف...';

            const url = deleteLocationEndpointTemplate.replace('__ID__', String(id));
            fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            }).then(async (res) => {
                const json = await res.json().catch(() => ({}));
                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'تعذّر حذف الموقع.');
                }

                sitesData = sitesData.filter(s => !(s.site_type === 'custom' && Number(s.id) === id));
                renderSitesList();
                renderSiteMarkers();
                customLocHint.textContent = 'تم حذف الموقع بنجاح.';
            }).catch((err) => {
                customLocHint.textContent = err?.message || 'حدث خطأ أثناء حذف الموقع.';
                delBtn.disabled = false;
                delBtn.textContent = 'حذف الموقع';
            });
            return;
        }

        if (ev.target.closest('a')) return;
        const item = ev.target.closest('[data-site-key]');
        if (!item) return;

        const key = String(item.getAttribute('data-site-key'));
        const site = sitesData.find(s => String(s.key || `site-${s.id}`) === key);
        if (!site) return;
        focusOnMap(site.latitude, site.longitude, siteMarkerByKey[key]);
    });

    // instant search (without Enter)
    const sidebarSearch = document.getElementById('sidebarSearch');
    if (sidebarSearch) {
        sidebarSearch.addEventListener('input', function () {
            searchTerm = this.value || '';
            renderEngList(lastEngData);
            renderSitesList();
        });
    }

    // custom locations form
    const customLocDetails = document.getElementById('customLocDetails');
    const customLocName = document.getElementById('customLocName');
    const customLocIcon = document.getElementById('customLocIcon');
    const customMapsLink = document.getElementById('customMapsLink');
    const pickFromMapBtn = document.getElementById('pickFromMapBtn');
    const useMyLocationBtn = document.getElementById('useMyLocationBtn');
    const saveCustomLocBtn = document.getElementById('saveCustomLocBtn');
    const customLocHint = document.getElementById('customLocHint');

    function setPickedCoords(lat, lng) {
        const latVal = Number(lat).toFixed(7);
        const lngVal = Number(lng).toFixed(7);
        customMapsLink.value = mapsLinkByCoords(latVal, lngVal);
        customLocHint.textContent = 'تم جلب رابط الموقع من الخريطة.';

        if (pickPreviewMarker) map.removeLayer(pickPreviewMarker);
        pickPreviewMarker = L.marker([lat, lng], { icon: makeCustomIcon(customLocIcon.value) }).addTo(map);
        pickPreviewMarker.bindPopup('الموقع الجديد (قبل الحفظ)').openPopup();
    }

    function setPickMode(active) {
        pickMode = active;
        pickFromMapBtn.classList.toggle('active', active);
        pickFromMapBtn.textContent = active ? 'اضغط على الخريطة الآن...' : 'تحديد من الخريطة';
        customLocHint.textContent = active
            ? 'تم تفعيل وضع الاختيار: اضغط على أي نقطة في الخريطة.'
            : (customMapsLink.value
                ? 'الرابط جاهز للحفظ.'
                : 'أدخل الاسم والشكل، ثم الصق الرابط أو اجلبه من الخريطة.');
    }

    pickFromMapBtn.addEventListener('click', function () {
        setPickMode(!pickMode);
    });

    map.on('click', function (e) {
        if (!pickMode) return;
        setPickedCoords(e.latlng.lat, e.latlng.lng);
        setPickMode(false);
    });

    customLocIcon.addEventListener('change', function () {
        if (!pickPreviewMarker) return;
        map.removeLayer(pickPreviewMarker);
        const point = pickPreviewMarker.getLatLng();
        pickPreviewMarker = L.marker([point.lat, point.lng], { icon: makeCustomIcon(customLocIcon.value) }).addTo(map);
        pickPreviewMarker.bindPopup('الموقع الجديد (قبل الحفظ)').openPopup();
    });

    useMyLocationBtn.addEventListener('click', function () {
        if (!navigator.geolocation) {
            customLocHint.textContent = 'المتصفح لا يدعم تحديد الموقع الحالي.';
            return;
        }
        customLocHint.textContent = 'جاري جلب موقعك الحالي...';
        navigator.geolocation.getCurrentPosition(
            pos => {
                setPickedCoords(pos.coords.latitude, pos.coords.longitude);
                focusOnMap(pos.coords.latitude, pos.coords.longitude);
            },
            () => {
                customLocHint.textContent = 'تعذّر جلب الموقع الحالي.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    saveCustomLocBtn.addEventListener('click', async function () {
        const name = (customLocName.value || '').trim();
        const icon = customLocIcon.value;
        const mapsLink = (customMapsLink.value || '').trim();

        if (!name) {
            customLocHint.textContent = 'يرجى إدخال اسم الموقع.';
            return;
        }
        if (!mapsLink) {
            customLocHint.textContent = 'يرجى لصق رابط خرائط Google أو استخدام زر تحديد من الخريطة.';
            return;
        }

        saveCustomLocBtn.disabled = true;
        saveCustomLocBtn.textContent = 'جاري الحفظ...';

        try {
            const fd = new FormData();
            fd.append('_token', csrfToken);
            fd.append('name', name);
            fd.append('icon', icon);
            fd.append('maps_link', mapsLink);

            const res = await fetch(storeLocationEndpoint, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: fd
            });

            const json = await res.json();
            if (!res.ok || !json.success || !json.location) {
                customLocHint.textContent = json.message || 'تعذّر حفظ الموقع.';
                return;
            }

            sitesData.push(json.location);
            renderSitesList();
            renderSiteMarkers();
            layerVisible.sites = true;
            document.getElementById('toggleSites')?.classList.remove('off');

            const newKey = String(json.location.key || `custom-${json.location.id}`);
            focusOnMap(json.location.latitude, json.location.longitude, siteMarkerByKey[newKey]);

            customLocName.value = '';
            customMapsLink.value = '';
            if (pickPreviewMarker) {
                map.removeLayer(pickPreviewMarker);
                pickPreviewMarker = null;
            }
            customLocHint.textContent = 'تم حفظ الموقع بنجاح.';
            if (customLocDetails) customLocDetails.open = false;
        } catch (_) {
            customLocHint.textContent = 'حدث خطأ أثناء حفظ الموقع.';
        } finally {
            saveCustomLocBtn.disabled = false;
            saveCustomLocBtn.textContent = 'حفظ الموقع';
        }
    });

    render(initial);

    const allPoints = [
        ...initial.filter(e => typeof e.latitude === 'number').map(e => [e.latitude, e.longitude]),
        ...sitesData.map(s => [s.latitude, s.longitude])
    ];
    if (allPoints.length === 1) map.setView(allPoints[0], 14);
    else if (allPoints.length > 1) map.fitBounds(allPoints, { padding: [30, 30] });

    if (trackingEnabled) setInterval(refresh, 30000);
})();
</script>
@endsection
