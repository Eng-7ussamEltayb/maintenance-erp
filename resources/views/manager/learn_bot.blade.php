@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap');

    .learnbot-page,
    .learnbot-page * {
        font-family: 'Cairo', sans-serif !important;
    }

    .learnbot-page {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 18px 12px 28px;
        color: #0f172a;
    }

    .hero-card {
        display: block;
        border-radius: 16px;
        padding: 20px;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, .16), transparent 34%),
            radial-gradient(circle at 88% 84%, rgba(225, 29, 72, .14), transparent 32%),
            linear-gradient(140deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid #1e293b;
        box-shadow: 0 16px 32px rgba(2, 6, 23, .24);
        margin-bottom: 14px;
    }

    .hero-tools {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
        margin-top: 0;
    }

    .hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
    }

    .hero-stat {
        border: 1px solid rgba(148, 163, 184, .35);
        background: rgba(15, 23, 42, .48);
        border-radius: 10px;
        padding: 8px 10px;
    }

    .hero-stat-k {
        color: #93c5fd;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .hero-stat-v {
        color: #f8fafc;
        font-size: 14px;
        font-weight: 900;
    }


    .search-input {
        width: 100%;
        border: 1px solid rgba(148, 163, 184, .35);
        border-radius: 10px;
        padding: 10px 12px;
        background: rgba(15, 23, 42, .48);
        color: #f8fafc;
        font-size: 13px;
        font-weight: 700;
        outline: none;
    }

    .search-input::placeholder {
        color: #94a3b8;
    }

    .search-input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, .2);
    }

    .guide-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 14px;
        align-items: start;
    }

    .guide-nav {
        position: sticky;
        top: 78px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, .06);
        padding: 12px;
    }

    .guide-nav h3 {
        margin: 0 0 8px;
        font-size: 15px;
        color: #0f172a;
        font-weight: 900;
    }

    .guide-nav p {
        margin: 0 0 10px;
        font-size: 12px;
        color: #64748b;
        font-weight: 700;
    }

    .guide-link {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #334155;
        text-decoration: none;
        padding: 8px 10px;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 6px;
        transition: .2s;
        cursor: pointer;
    }

    .guide-link:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .guide-link.is-active {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1d4ed8;
    }

    .guide-link.is-hidden {
        display: none;
    }

    .content-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .content-panel {
        display: none;
    }

    .content-panel.is-active {
        display: block;
    }

    .empty-panel {
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #fff;
        color: #64748b;
        text-align: center;
        padding: 18px;
        font-size: 13px;
        font-weight: 800;
    }

    .section-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 12px 14px;
    }

    .section-head h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 900;
        color: #0f172a;
    }

    .section-head p {
        margin: 4px 0 0;
        font-size: 12px;
        color: #64748b;
        font-weight: 700;
    }

    .section-body {
        padding: 12px;
    }

    .journey-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .journey-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        padding: 12px;
    }

    .journey-title {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 900;
    }

    .journey-meta {
        font-size: 11px;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        padding: 4px 8px;
        display: inline-flex;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .journey-goal {
        margin: 0 0 10px;
        color: #475569;
        font-size: 12px;
        line-height: 1.8;
        font-weight: 700;
    }

    .journey-steps {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .journey-step {
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        padding: 8px 9px;
    }

    .journey-step-title {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 12px;
        font-weight: 900;
    }

    .journey-step-details {
        margin: 0 0 6px;
        color: #475569;
        font-size: 12px;
        line-height: 1.7;
        font-weight: 700;
    }

    .go-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #1e293b;
        text-decoration: none;
        padding: 5px 8px;
        font-size: 11px;
        font-weight: 800;
    }

    .go-link:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .module-card {
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #fff;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .module-head {
        padding: 12px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    .module-title {
        margin: 0 0 6px;
        color: #0f172a;
        font-size: 17px;
        font-weight: 900;
    }

    .module-summary {
        margin: 0;
        color: #475569;
        font-size: 12px;
        line-height: 1.8;
        font-weight: 700;
    }

    .module-tools {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 9px;
    }

    .module-tool {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 8px;
        text-decoration: none;
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 900;
        border: 1px solid #d1d5db;
        color: #1e293b;
        background: #fff;
    }

    .module-tool.primary {
        border-color: #1d4ed8;
        background: #1d4ed8;
        color: #fff;
    }

    .module-tool:hover {
        transform: translateY(-1px);
    }

    .module-progress-wrap {
        margin-top: 10px;
    }

    .module-progress-label {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
    }

    .module-progress-track {
        width: 100%;
        height: 8px;
        border-radius: 999px;
        overflow: hidden;
        background: #e2e8f0;
    }

    .module-progress-bar {
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #2563eb, #22c55e);
    }

    .module-body {
        display: block;
        padding: 12px;
        background: #fcfdff;
    }

    .step-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .step-item {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        padding: 9px;
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 10px;
    }

    .step-checkbox-wrap {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .step-checkbox-wrap input {
        width: 16px;
        height: 16px;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .step-title {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 900;
    }

    .step-details {
        margin: 0 0 6px;
        color: #475569;
        font-size: 12px;
        line-height: 1.8;
        font-weight: 700;
    }

    .step-help {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
    }

    .module-notes {
        margin: 10px 0 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .module-notes li {
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        padding: 7px 8px;
        font-weight: 700;
    }

    .no-results {
        display: none;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #fff;
        color: #64748b;
        text-align: center;
        padding: 16px;
        font-size: 13px;
        font-weight: 800;
    }

    @media (max-width: 1200px) {
        .hero-card {
            padding: 16px;
        }

        .hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 1024px) {
        .guide-layout {
            grid-template-columns: 1fr;
        }

        .guide-nav {
            position: static;
        }

        .journey-grid {
            grid-template-columns: 1fr;
        }

        .hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 620px) {
        .hero-stats {
            grid-template-columns: 1fr;
        }
    }

</style>

<div class="learnbot-page" dir="rtl">
    <section class="hero-card">
        <div class="hero-tools">
            <input id="learnbotSearch" class="search-input" type="text" placeholder="ابحث عن القسم المطلوب: العملاء، المهام، العقود، الإعدادات...">

            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-k">الوحدات التعليمية</div>
                    <div class="hero-stat-v">{{ $stats['modules_count'] ?? 0 }}</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-k">المسارات الجاهزة</div>
                    <div class="hero-stat-v">{{ $stats['journeys_count'] ?? 0 }}</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-k">إجمالي الخطوات</div>
                    <div class="hero-stat-v">{{ $stats['steps_count'] ?? 0 }}</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-k">روابط مباشرة للتدريب</div>
                    <div class="hero-stat-v">{{ $stats['direct_links_count'] ?? 0 }}</div>
                </div>
            </div>

        </div>
    </section>

    <div class="guide-layout">
        <aside class="guide-nav">
            <h3>خريطة الدليل</h3>
            <p>اضغط على القسم المطلوب، وسيظهر فقط شرحه في الجهة اليسرى.</p>

            <button type="button" class="guide-link" data-view-trigger="journeys-block" data-search="{{ $journeysSearchBlob }}">
                <span>🧭</span>
                <span>المسارات التنفيذية الجاهزة</span>
            </button>
            @foreach($modules as $module)
                @php
                    $moduleSearch = implode(' ', array_merge([$module['title'], $module['summary']], $module['keywords']));
                @endphp
                <button type="button" class="guide-link" data-view-trigger="module-{{ $module['id'] }}" data-search="{{ $moduleSearch }}">
                    <span>{{ $module['icon'] }}</span>
                    <span>{{ $module['title'] }}</span>
                </button>
            @endforeach
        </aside>

        <div class="content-stack">
            <div id="emptyPanel" class="empty-panel">
                اختر القسم المطلوب من القائمة اليمنى ليظهر الشرح التفصيلي هنا.
            </div>

            <section id="journeys-block" class="section-card content-panel" data-panel>
                <div class="section-head">
                    <div>
                        <h2>المسارات التنفيذية الجاهزة</h2>
                        <p>ابدأ بمسار كامل من البداية إلى النهاية حسب المهمة التي تريد تنفيذها.</p>
                    </div>
                </div>

                <div class="section-body">
                    <div class="journey-grid">
                        @foreach($journeys as $journey)
                            <article class="journey-card">
                                <h3 class="journey-title">{{ $journey['title'] }}</h3>
                                <span class="journey-meta">المدة التقديرية: {{ $journey['eta'] }}</span>
                                <p class="journey-goal">{{ $journey['goal'] }}</p>

                                <ul class="journey-steps">
                                    @foreach($journey['steps'] as $stepIndex => $step)
                                        <li class="journey-step">
                                            <p class="journey-step-title">{{ $stepIndex + 1 }}. {{ $step['title'] }}</p>
                                            <p class="journey-step-details">{{ $step['details'] }}</p>
                                            @if(!empty($step['action']['url']))
                                                <a class="go-link" href="{{ $step['action']['url'] }}">{{ $step['action']['cta'] }}</a>
                                            @elseif(!empty($step['action']['label']))
                                                <span class="step-help">إجراء يدوي: {{ $step['action']['label'] }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            @foreach($modules as $module)
                <section id="module-{{ $module['id'] }}" class="section-card content-panel" data-panel>
                    <div class="module-head">
                        <h3 class="module-title">{{ $module['icon'] }} {{ $module['title'] }}</h3>
                        <p class="module-summary">{{ $module['summary'] }}</p>

                        <div class="module-tools">
                            @foreach($module['links'] as $link)
                                @if(!empty($link['url']))
                                    <a href="{{ $link['url'] }}" class="module-tool {{ $link['variant'] === 'primary' ? 'primary' : '' }}">
                                        <span>{{ $link['label'] }}</span>
                                        <span>•</span>
                                        <span>{{ $link['cta'] }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        <div class="module-progress-wrap">
                            <div class="module-progress-label">
                                <span>نسبة إتمامك لهذه الوحدة</span>
                                <span class="module-progress-text" data-progress-text="module-{{ $module['id'] }}">0%</span>
                            </div>
                            <div class="module-progress-track">
                                <div class="module-progress-bar" data-progress-bar="module-{{ $module['id'] }}"></div>
                            </div>
                        </div>
                    </div>

                    <div class="module-body">
                        <ul class="step-list">
                            @foreach($module['steps'] as $stepIndex => $step)
                                @php $stepKey = 'module-' . $module['id'] . '-step-' . $stepIndex; @endphp
                                <li class="step-item">
                                    <label class="step-checkbox-wrap">
                                        <input type="checkbox" class="step-checkbox" data-module="module-{{ $module['id'] }}" data-step-key="{{ $stepKey }}">
                                        <span>تم</span>
                                    </label>

                                    <div>
                                        <p class="step-title">{{ $stepIndex + 1 }}. {{ $step['title'] }}</p>
                                        <p class="step-details">{{ $step['details'] }}</p>

                                        @if(!empty($step['action']['url']))
                                            <a class="go-link" href="{{ $step['action']['url'] }}">{{ $step['action']['cta'] }}</a>
                                        @elseif(!empty($step['action']['label']))
                                            <div class="step-help">إجراء يدوي: {{ $step['action']['label'] }}</div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <ul class="module-notes">
                            @foreach($module['notes'] as $note)
                                <li>{{ $note }}</li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            @endforeach

            <div id="noResultsMessage" class="no-results">
                لا توجد نتائج مطابقة للبحث الحالي. جرّب كلمات مثل: العملاء، المهام، الزيارات، الإعدادات.
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const storagePrefix = 'learnbot.progress.';
        const searchInput = document.getElementById('learnbotSearch');
        const emptyPanel = document.getElementById('emptyPanel');
        const noResultsMessage = document.getElementById('noResultsMessage');
        const panels = Array.from(document.querySelectorAll('[data-panel]'));
        const guideLinks = Array.from(document.querySelectorAll('.guide-link[data-view-trigger]'));
        const modulePanels = Array.from(document.querySelectorAll('[id^="module-"]'));
        let activePanelId = null;

        function normalize(text) {
            return (text || '')
                .toString()
                .toLowerCase()
                .replace(/[\u064b-\u0652]/g, '')
                .replace(/[أإآ]/g, 'ا')
                .replace(/ة/g, 'ه')
                .replace(/[^\u0600-\u06FFa-z0-9\s]/gi, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function updateModuleProgress(moduleId) {
            const checkboxes = Array.from(document.querySelectorAll('.step-checkbox[data-module="' + moduleId + '"]'));
            const checked = checkboxes.filter(c => c.checked).length;
            const total = checkboxes.length || 1;
            const percentage = Math.round((checked / total) * 100);

            const textEl = document.querySelector('[data-progress-text="' + moduleId + '"]');
            const barEl = document.querySelector('[data-progress-bar="' + moduleId + '"]');
            if (textEl) textEl.textContent = percentage + '%';
            if (barEl) barEl.style.width = percentage + '%';
        }

        function loadProgress() {
            document.querySelectorAll('.step-checkbox').forEach((checkbox) => {
                const key = checkbox.dataset.stepKey;
                const saved = localStorage.getItem(storagePrefix + key);
                checkbox.checked = saved === '1';
            });

            modulePanels.forEach((panel) => {
                updateModuleProgress(panel.id);
            });
        }

        function activatePanel(panelId, updateHash = true) {
            const targetPanel = panelId ? document.getElementById(panelId) : null;

            panels.forEach((panel) => {
                panel.classList.remove('is-active');
            });

            guideLinks.forEach((link) => {
                link.classList.remove('is-active');
            });

            if (!targetPanel) {
                activePanelId = null;
                if (emptyPanel) {
                    emptyPanel.style.display = 'block';
                }
                return;
            }

            targetPanel.classList.add('is-active');

            const activeLink = guideLinks.find((link) => link.dataset.viewTrigger === panelId);
            if (activeLink) {
                activeLink.classList.add('is-active');
            }

            activePanelId = panelId;
            if (emptyPanel) {
                emptyPanel.style.display = 'none';
            }

            if (updateHash) {
                window.location.hash = panelId;
            }
        }

        function applyFilter() {
            const query = normalize(searchInput?.value || '');
            let visibleLinks = 0;

            guideLinks.forEach((link) => {
                const target = normalize(link.dataset.search || link.textContent || '');
                const show = !query || target.includes(query);
                link.classList.toggle('is-hidden', !show);
                if (show) {
                    visibleLinks++;
                }
            });

            if (activePanelId) {
                const activeLink = guideLinks.find((link) => link.dataset.viewTrigger === activePanelId);
                if (!activeLink || activeLink.classList.contains('is-hidden')) {
                    activatePanel(null, false);
                }
            }

            if (visibleLinks === 0) {
                noResultsMessage.style.display = 'block';
                panels.forEach((panel) => panel.classList.remove('is-active'));
                if (emptyPanel) {
                    emptyPanel.style.display = 'none';
                }
                return;
            }

            noResultsMessage.style.display = 'none';
            if (!activePanelId && emptyPanel) {
                emptyPanel.style.display = 'block';
            }
        }

        guideLinks.forEach((link) => {
            link.addEventListener('click', function () {
                activatePanel(link.dataset.viewTrigger);
            });
        });

        document.querySelectorAll('.step-checkbox').forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                localStorage.setItem(storagePrefix + checkbox.dataset.stepKey, checkbox.checked ? '1' : '0');
                updateModuleProgress(checkbox.dataset.module);
            });
        });

        const hashPanel = window.location.hash ? window.location.hash.substring(1) : '';
        if (hashPanel && document.getElementById(hashPanel)) {
            activatePanel(hashPanel, false);
        } else {
            activatePanel(null, false);
        }

        searchInput?.addEventListener('input', applyFilter);

        loadProgress();
        applyFilter();
    })();
</script>
@endsection
