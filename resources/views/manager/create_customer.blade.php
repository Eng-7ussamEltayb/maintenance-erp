


@extends('layouts.app')

@section('content')
    <style>
        .customer-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .triple-grid {
            grid-column: span 2;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        .actions-row {
            grid-column: span 2;
            text-align: left;
            margin-top: 15px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .nisho-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 999999;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .nisho-overlay.active { display: flex; }

        .nisho-box {
            width: min(92vw, 420px);
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 20px 40px rgba(2, 6, 23, 0.2);
            padding: 18px;
            text-align: right;
            animation: nishoIn .22s ease;
        }

        .nisho-title { color: #0f172a; font-size: 16px !important; margin-bottom: 8px; }
        .nisho-sub { color: #64748b; font-size: 13px !important; margin-bottom: 12px; }

        .nisho-track {
            width: 100%;
            height: 8px;
            background: #eef2f7;
            border-radius: 999px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .nisho-bar {
            width: 0;
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #ef4444 0%, #b91c1c 100%);
            transition: width .15s linear;
        }

        .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }

        .btn-save-loading {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-save-loading .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #fff;
            border-radius: 50%;
            display: none;
            animation: spinSave 0.8s linear infinite;
        }

        .btn-save-loading.is-saving .spinner {
            display: inline-block;
        }

        .field-required {
            color: #dc2626;
        }

        .autocomplete-wrap {
            position: relative;
        }

        .autocomplete-box {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            left: 0;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            max-height: 220px;
            overflow-y: auto;
            z-index: 50;
            display: none;
        }

        .autocomplete-box.show {
            display: block;
            animation: fadeInSave 0.16s ease;
        }

        .autocomplete-item {
            width: 100%;
            border: none;
            background: transparent;
            text-align: right;
            padding: 10px 12px;
            cursor: pointer;
            font-size: 13px;
            color: #1f2937;
            border-bottom: 1px solid #f3f4f6;
        }

        .autocomplete-item:last-child {
            border-bottom: none;
        }

        .autocomplete-item:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        @keyframes spinSave {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeInSave {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes nishoIn {
            from { opacity: 0; transform: translateY(6px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 900px) {
            .customer-form {
                grid-template-columns: 1fr;
            }

            .triple-grid,
            .actions-row {
                grid-column: span 1;
            }

            .triple-grid {
                grid-template-columns: 1fr;
            }

            .actions-row {
                justify-content: stretch;
                flex-direction: column;
            }

            .actions-row a,
            .actions-row button {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }
    </style>

    <div style="margin-bottom: 20px;">
        <h1 class="page-title">إضافة عميل جديد</h1>
        <p class="page-subtitle">أدخل تفاصيل العميل والمنشأة بدقة.</p>
    </div>

    {{-- عرض رسائل الخطأ من السيرفر --}}
    @if($errors->any())
        <div style="background-color: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f87171;">
            <ul style="margin: 0; padding-right: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form id="createCustomerForm" action="{{ route('customers.store') }}" method="POST" class="customer-form" novalidate>
            @csrf
            
            <div style="grid-column: span 2;">
                <h4 style="color: #8b0000; margin-bottom: 10px; border-bottom: 1px dashed #d1d5db; padding-bottom: 8px;">البيانات الأساسية</h4>
            </div>

            {{-- حقل الاسم: إجباري --}}
            <div>
                <label style="display: block; margin-bottom: 8px; color: #374151;">اسم العميل / المنشأة <span style="color: red;">*</span>:</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="أدخل اسم العميل" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: #374151;">نوع العميل <span class="field-required">*</span>:</label>
                <select  required name="customer_type" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; background: white;">
                    <option value="">اختر نوع العميل...</option>
                    <option value="فرد" {{ old('customer_type') == 'فرد' ? 'selected' : '' }}>فرد</option>
                    <option value="مؤسسة" {{ old('customer_type') == 'مؤسسة' ? 'selected' : '' }}>مؤسسة</option>
                    <option value="شركة" {{ old('customer_type') == 'شركة' ? 'selected' : '' }}>شركة</option>
                    <option value="جهة حكومية" {{ old('customer_type') == 'جهة حكومية' ? 'selected' : '' }}>جهة حكومية</option>
                </select>
            </div>

            <div style="grid-column: span 2; margin-top: 10px;">
                <h4 style="color: #8b0000; margin-bottom: 10px; border-bottom: 1px dashed #d1d5db; padding-bottom: 8px;">بيانات التواصل</h4>
            </div>

            <div class="triple-grid">
                
                {{-- الرقم الموحد: إجباري + أرقام فقط --}}
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">الرقم الموحد <span style="color: red;">*</span>:</label>
                    <input type="text" 
                           name="unified_number" 
                           value="{{ old('unified_number') }}" 
                           required 
                           inputmode="numeric"
                           pattern="[0-9]*"
                           autocomplete="off"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                </div>

                {{-- رقم الهاتف: إجباري + أرقام فقط --}}
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">رقم الهاتف / الجوال <span style="color: red;">*</span>:</label>
                    <input type="text" 
                           name="phone" 
                           value="{{ old('phone') }}" 
                           required 
                           inputmode="numeric"
                           pattern="[0-9]*"
                           autocomplete="off"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')" 
                           style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">البريد الإلكتروني (الإيميل):</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="example@domain.com" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                </div>

            </div>

            <div style="grid-column: span 2; margin-top: 10px;">
                <h4 style="color: #8b0000; margin-bottom: 10px; border-bottom: 1px dashed #d1d5db; padding-bottom: 8px;">الموقع الجغرافي</h4>
            </div>

            <div class="triple-grid">
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">المدينة <span class="field-required">*</span>:</label>
                    <div class="autocomplete-wrap" id="cityWrap">
                        <input id="cityInput" type="text" name="city" value="{{ old('city') }}" required autocomplete="off" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <div id="citySuggestions" class="autocomplete-box"></div>
                    </div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">الحي:</label>
                    <div class="autocomplete-wrap" id="districtWrap">
                        <input id="districtInput" type="text" name="district" value="{{ old('district') }}" autocomplete="off" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <div id="districtSuggestions" class="autocomplete-box"></div>
                    </div>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; color: #374151;">الشارع:</label>
                    <div class="autocomplete-wrap" id="streetWrap">
                        <input id="streetInput" type="text" name="street" value="{{ old('street') }}" autocomplete="off" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px;">
                        <div id="streetSuggestions" class="autocomplete-box"></div>
                    </div>
                </div>
            </div>

            <div class="actions-row">
                <a href="{{ route('customers.index') }}" style="padding: 12px 30px; background: #e5e7eb; color: #374151; text-decoration: none; border-radius: 8px; border: 1px solid #d1d5db; font-size: 16px;">إلغاء</a>
                <button id="saveCustomerBtn" type="submit" class="btn-primary btn-save-loading" style="padding: 12px 40px; font-size: 16px;">
                    <span class="spinner"></span>
                    <span id="saveBtnText">حفظ بيانات العميل ✔</span>
                </button>
            </div>
        </form>
    </div>

    <div class="nisho-overlay" id="nishoOverlay">
        <div class="nisho-box">
            <h4 class="nisho-title fw-800">جاري حفظ بيانات العميل...</h4>
            <p class="nisho-sub fw-600">نيشو: يتم تجهيز العملية</p>
            <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
            <p class="nisho-note fw-700" id="nishoPercent">0%</p>
        </div>
    </div>

    <script>
        (function () {
            const saudiAddress = {
                'الرياض': {
                    'الملز': ['شارع الأحساء', 'شارع جرير', 'شارع الستين'],
                    'النخيل': ['طريق الأمير تركي', 'طريق أنس بن مالك', 'شارع التخصصي'],
                    'الياسمين': ['طريق الملك عبدالعزيز', 'شارع أبي بكر الصديق', 'طريق الثمامة'],
                    'الروضة': ['شارع خالد بن الوليد', 'شارع الحسن بن علي', 'طريق خريص'],
                    'العليا': ['طريق الملك فهد', 'شارع العليا العام', 'شارع موسى بن نصير']
                },
                'جدة': {
                    'الروضة': ['شارع التحلية', 'شارع الأمير سلطان', 'شارع صاري'],
                    'السلامة': ['شارع صاري', 'شارع قريش', 'شارع الأمير سلطان'],
                    'النعيم': ['طريق المدينة', 'شارع حراء', 'طريق الأمير ماجد'],
                    'البوادي': ['شارع قريش', 'شارع الأمير سلطان', 'شارع الستين'],
                    'الشاطئ': ['طريق الكورنيش', 'شارع الأمير فيصل بن فهد', 'طريق الملك عبدالعزيز']
                },
                'مكة المكرمة': {
                    'العزيزية': ['شارع العزيزية العام', 'شارع الحج', 'طريق المسجد الحرام'],
                    'الشرائع': ['طريق الشرائع', 'شارع 64', 'شارع إبراهيم الجفالي'],
                    'النسيم': ['شارع عبدالله عريف', 'طريق الليث', 'شارع الستين'],
                    'الزاهر': ['طريق المدينة المنورة', 'شارع الحجون', 'شارع المنصور']
                },
                'المدينة المنورة': {
                    'العزيزية': ['طريق الملك عبدالله', 'شارع سلطانة', 'شارع الإمام البخاري'],
                    'قباء': ['طريق قباء', 'شارع الأمير عبدالمجيد', 'شارع قربان'],
                    'الدفاع': ['طريق المطار', 'شارع خالد بن الوليد', 'شارع الأمير نايف'],
                    'الفيصلية': ['شارع الملك فيصل', 'طريق الهجرة', 'شارع أبو ذر']
                },
                'الدمام': {
                    'الشاطئ': ['طريق الخليج', 'شارع الأمير محمد بن فهد', 'شارع الأشرعة'],
                    'الفيصلية': ['شارع عمر بن الخطاب', 'شارع الإمام علي', 'طريق الملك فهد'],
                    'بدر': ['طريق الأمير نايف', 'شارع أبو بكر الصديق', 'شارع عثمان بن عفان'],
                    'الندى': ['شارع الأمير متعب', 'طريق الخليج', 'شارع 18']
                },
                'الخبر': {
                    'العليا': ['طريق الملك فهد', 'شارع البيبسي', 'شارع فراس بن النضر'],
                    'الثقبة': ['شارع مكة', 'شارع الظهران', 'شارع 10'],
                    'العقربية': ['شارع الأمير حمود', 'شارع فراس بن النضر', 'شارع 9'],
                    'الحزام الذهبي': ['طريق الأمير فيصل بن فهد', 'شارع 21', 'شارع 22']
                },
                'الظهران': {
                    'الدوحة الجنوبية': ['طريق الملك سعود', 'شارع الظهران الجبيل', 'شارع 5'],
                    'القصور': ['شارع الأمير سلطان', 'شارع 3', 'شارع 4'],
                    'الجامعة': ['شارع جامعة الملك فهد', 'شارع الظهران', 'شارع المكتبات']
                },
                'الطائف': {
                    'الشفا': ['طريق الشفا', 'شارع التلفريك', 'شارع الهدا'],
                    'الحوية': ['طريق المطار', 'شارع الستين', 'طريق الرياض'],
                    'الفيصلية': ['شارع شهار', 'شارع الجيش', 'شارع أبو بكر الصديق']
                },
                'تبوك': {
                    'المروج': ['طريق الملك خالد', 'شارع الثلاثين', 'شارع العشرين'],
                    'الورود': ['طريق الملك فهد', 'شارع الأمير سلطان', 'شارع العليا'],
                    'الفيصلية': ['شارع الإمام تركي', 'شارع الملك فيصل', 'طريق المدينة']
                },
                'أبها': {
                    'المنسك': ['طريق الملك عبدالله', 'شارع أبها الخميس', 'شارع الإمام سعود'],
                    'الخالدية': ['شارع الملك فهد', 'شارع الأمير سلطان', 'شارع القصر'],
                    'شمسان': ['شارع شمسان', 'طريق السودة', 'شارع الفنادق']
                },
                'بريدة': {
                    'الصفاء': ['شارع النهضة', 'شارع الإمام البخاري', 'طريق الملك سلمان'],
                    'الريان': ['شارع عثمان بن عفان', 'شارع الأمير نايف', 'شارع الثلاثين'],
                    'الروضة': ['طريق الملك عبدالعزيز', 'شارع التغيرة', 'شارع الأمير فيصل']
                }
            };

            const saudiCities = [
                'الرياض','جدة','مكة المكرمة','المدينة المنورة','الدمام','الخبر','الظهران','الطائف','تبوك','أبها','خميس مشيط','بريدة','عنيزة','حائل','عرعر','سكاكا','القريات','نجران','جازان','الباحة','الأحساء','الهفوف','المبرز','الجبيل','القطيف','ينبع','رابغ','الليث','القنفذة','بيشة','محايل عسير','أحد رفيدة','بلقرن','رجال ألمع','النماص','تنومة','ظهران الجنوب','سراة عبيدة','تثليث','الخرمة','رنية','تربة','المويه','ميسان','الخرج','الدرعية','الدوادمي','المجمعة','القويعية','وادي الدواسر','الأفلاج','الزلفي','شقراء','حوطة بني تميم','عفيف','السليل','ضرماء','المزاحمية','رماح','ثادق','حريملاء','مرات','الحريق','الغاط','الدلم','الرس','البكيرية','المذنب','البدائع','رياض الخبراء','عيون الجواء','بقعاء','الغزالة','الشنان','موقق','رفحاء','طريف','دومة الجندل','شرورة','حبونا','بدر الجنوب','يدمة','ثار','صبيا','أبو عريش','صامطة','بيش','الدرب','أحد المسارحة','العارضة','الريث','فيفاء','هروب','الطوال','فرسان','الداير','العيدابي','الموسم','بلجرشي','المندق','المخواة','قلوة','العقيق','القرى','بني حسن','الحجرة','غامد الزناد','رأس تنورة','بقيق','الخفجي','النعيرية','قرية العليا','حفر الباطن','ينبع الصناعية','خليص','الكامل','العرضيات','بدر','العلا','خيبر','الحناكية','المهد','وادي الفرع','أملج','الوجه','ضباء','حقل','تيماء','أبو عريش','الشملي','الأرطاوية','تمير','حوطة سدير','روضة سدير','جلاجل','البدع'
            ];

            const sharedDistrictStreetMap = {
                'الروضة': ['شارع الملك فهد', 'شارع الأمير سلطان', 'شارع التحلية'],
                'الفيصلية': ['طريق الملك عبدالعزيز', 'شارع الإمام سعود', 'شارع عمر بن الخطاب'],
                'النزهة': ['شارع النزهة', 'شارع الأمير ماجد', 'طريق المطار'],
                'السلامة': ['شارع قريش', 'شارع صاري', 'شارع الأمير سلطان'],
                'النسيم': ['شارع النسيم', 'شارع الستين', 'شارع خالد بن الوليد'],
                'المروة': ['شارع حراء', 'شارع الأمير ماجد', 'شارع المكرونة'],
                'اليرموك': ['طريق الإمام عبدالله بن سعود', 'شارع النجاح', 'شارع الخليج'],
                'النهضة': ['شارع النهضة', 'طريق الملك عبدالله', 'شارع أبي بكر الصديق'],
                'الصفا': ['شارع الأربعين', 'شارع فلسطين', 'شارع عبدالله السليمان'],
                'العزيزية': ['شارع العزيزية', 'طريق الملك خالد', 'شارع الجامعة'],
                'الخالدية': ['شارع الخالدية', 'شارع الأمير تركي', 'شارع الملك سعود'],
                'الورود': ['شارع العليا', 'شارع التخصصي', 'طريق الملك فهد'],
                'الشاطئ': ['طريق الكورنيش', 'شارع الخليج', 'شارع الأمير فيصل'],
                'الربيع': ['طريق الثمامة', 'طريق الملك عبدالعزيز', 'شارع أبي بكر الصديق'],
                'الندى': ['طريق عثمان بن عفان', 'طريق الأمير محمد بن سلمان', 'شارع القلم'],
                'الرحاب': ['شارع الرحاب', 'شارع الأمير نايف', 'شارع الستين'],
                'السليمانية': ['شارع الأمير ممدوح', 'شارع الثلاثين', 'شارع الضباب'],
                'المحمدية': ['طريق الملك عبدالله', 'شارع التخصصي', 'شارع الترمذي'],
                'البوادي': ['شارع قريش', 'شارع الأمير سلطان', 'شارع حراء'],
                'الزهراء': ['شارع أحمد العطاس', 'شارع الأمير سلطان', 'شارع صاري']
            };

            const cityInput = document.getElementById('cityInput');
            const districtInput = document.getElementById('districtInput');
            const streetInput = document.getElementById('streetInput');
            const citySuggestions = document.getElementById('citySuggestions');
            const districtSuggestions = document.getElementById('districtSuggestions');
            const streetSuggestions = document.getElementById('streetSuggestions');

            const form = document.getElementById('createCustomerForm');
            const saveBtn = document.getElementById('saveCustomerBtn');
            const saveBtnText = document.getElementById('saveBtnText');
            const nishoOverlay = document.getElementById('nishoOverlay');
            const nishoBar = document.getElementById('nishoBar');
            const nishoPercent = document.getElementById('nishoPercent');

            function normalize(value) {
                return (value || '').trim().toLowerCase();
            }

            function closeSuggestions() {
                [citySuggestions, districtSuggestions, streetSuggestions].forEach((box) => {
                    box.classList.remove('show');
                    box.innerHTML = '';
                });
            }

            function renderSuggestions(box, items, onSelect) {
                box.innerHTML = '';

                if (!items.length) {
                    box.classList.remove('show');
                    return;
                }

                items.slice(0, 10).forEach((item) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'autocomplete-item';
                    btn.textContent = item;
                    btn.addEventListener('mousedown', function (e) {
                        e.preventDefault();
                        onSelect(item);
                        box.classList.remove('show');
                        box.innerHTML = '';
                    });
                    box.appendChild(btn);
                });

                box.classList.add('show');
            }

            function filterByInput(list, value) {
                const q = normalize(value);
                if (!q) return list;
                return list.filter(item => normalize(item).startsWith(q) || normalize(item).includes(q));
            }

            function resolveCityKey(inputValue) {
                const cities = Object.keys(saudiAddress);
                const exact = cities.find(c => c === inputValue);
                if (exact) return exact;
                return cities.find(c => normalize(c) === normalize(inputValue))
                    || cities.find(c => normalize(c).startsWith(normalize(inputValue)));
            }

            function resolveCityFromMasterList(inputValue) {
                const exact = saudiCities.find(c => c === inputValue);
                if (exact) return exact;
                return saudiCities.find(c => normalize(c) === normalize(inputValue))
                    || saudiCities.find(c => normalize(c).startsWith(normalize(inputValue)));
            }

            function getDistrictMapForCity(cityKey) {
                if (cityKey && saudiAddress[cityKey]) return saudiAddress[cityKey];
                return sharedDistrictStreetMap;
            }

            function resolveDistrictKey(districtMap, inputValue) {
                if (!districtMap) return null;
                const districts = Object.keys(districtMap);
                const exact = districts.find(d => d === inputValue);
                if (exact) return exact;
                return districts.find(d => normalize(d) === normalize(inputValue))
                    || districts.find(d => normalize(d).startsWith(normalize(inputValue)));
            }

            function updateCitySuggestions() {
                renderSuggestions(
                    citySuggestions,
                    filterByInput(saudiCities, cityInput.value),
                    function (selectedCity) {
                        cityInput.value = selectedCity;
                        districtInput.value = '';
                        streetInput.value = '';
                    }
                );
            }

            function updateDistrictSuggestions() {
                const cityKey = resolveCityKey(cityInput.value) || resolveCityFromMasterList(cityInput.value);
                const districtMap = getDistrictMapForCity(cityKey);
                const districts = Object.keys(districtMap);
                renderSuggestions(
                    districtSuggestions,
                    filterByInput(districts, districtInput.value),
                    function (selectedDistrict) {
                        districtInput.value = selectedDistrict;
                        streetInput.value = '';
                    }
                );
            }

            function updateStreetSuggestions() {
                const cityKey = resolveCityKey(cityInput.value) || resolveCityFromMasterList(cityInput.value);
                const districtMap = getDistrictMapForCity(cityKey);
                const districtKey = resolveDistrictKey(districtMap, districtInput.value);
                const streets = districtKey ? (districtMap[districtKey] || []) : [];
                renderSuggestions(
                    streetSuggestions,
                    filterByInput(streets, streetInput.value),
                    function (selectedStreet) {
                        streetInput.value = selectedStreet;
                    }
                );
            }

            cityInput.addEventListener('input', function () {
                updateCitySuggestions();
                districtInput.value = '';
                streetInput.value = '';
                districtSuggestions.classList.remove('show');
                districtSuggestions.innerHTML = '';
                streetSuggestions.classList.remove('show');
                streetSuggestions.innerHTML = '';
            });

            cityInput.addEventListener('focus', function () {
                updateCitySuggestions();
            });

            cityInput.addEventListener('change', function () {
                updateDistrictSuggestions();
                updateStreetSuggestions();
            });

            districtInput.addEventListener('input', function () {
                updateDistrictSuggestions();
                streetInput.value = '';
                streetSuggestions.classList.remove('show');
                streetSuggestions.innerHTML = '';
            });

            districtInput.addEventListener('focus', function () {
                updateDistrictSuggestions();
            });

            districtInput.addEventListener('change', function () {
                updateStreetSuggestions();
            });

            streetInput.addEventListener('input', function () {
                updateStreetSuggestions();
            });

            streetInput.addEventListener('focus', function () {
                updateStreetSuggestions();
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('.autocomplete-wrap')) {
                    closeSuggestions();
                }
            });

            [cityInput, districtInput, streetInput].forEach((el) => {
                el.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeSuggestions();
                });
            });

            if (form) {
                const arabicMessages = {
                    required: 'هذا الحقل إجباري.',
                    numberOnly: 'الرجاء إدخال أرقام فقط.'
                };

                const customTypeInput = form.querySelector('[name="customer_type"]');
                const cityRequiredInput = form.querySelector('[name="city"]');
                const unifiedInput = form.querySelector('[name="unified_number"]');
                const phoneInput = form.querySelector('[name="phone"]');

                [customTypeInput, cityRequiredInput, unifiedInput, phoneInput].forEach((input) => {
                    if (!input) return;
                    input.addEventListener('input', () => input.setCustomValidity(''));
                    input.addEventListener('change', () => input.setCustomValidity(''));
                    input.addEventListener('invalid', function () {
                        if (this.validity.valueMissing) {
                            this.setCustomValidity(arabicMessages.required);
                        } else if ((this.name === 'unified_number' || this.name === 'phone') && /[^0-9]/.test(this.value)) {
                            this.setCustomValidity(arabicMessages.numberOnly);
                        } else {
                            this.setCustomValidity('');
                        }
                    });
                });

                form.addEventListener('submit', function (e) {
                    if (form.dataset.nishoSubmitting === '1') {
                        return;
                    }

                    const requiredFields = [
                        form.querySelector('[name="name"]'),
                        customTypeInput,
                        unifiedInput,
                        phoneInput,
                        cityRequiredInput
                    ].filter(Boolean);

                    let hasError = false;
                    requiredFields.forEach((field) => {
                        field.setCustomValidity('');
                        if (!field.value || !String(field.value).trim()) {
                            field.setCustomValidity(arabicMessages.required);
                            hasError = true;
                        }
                    });

                    if (unifiedInput && /[^0-9]/.test(unifiedInput.value)) {
                        unifiedInput.setCustomValidity(arabicMessages.numberOnly);
                        hasError = true;
                    }

                    if (phoneInput && /[^0-9]/.test(phoneInput.value)) {
                        phoneInput.setCustomValidity(arabicMessages.numberOnly);
                        hasError = true;
                    }

                    if (hasError || !form.checkValidity()) {
                        e.preventDefault();
                        form.reportValidity();
                        return;
                    }

                    e.preventDefault();
                    form.dataset.nishoSubmitting = '1';

                    saveBtn.disabled = true;
                    saveBtn.classList.add('is-saving');
                    saveBtnText.textContent = 'نيشو: جاري الحفظ...';
                    nishoOverlay.classList.add('active');

                    let progress = 0;
                    const timer = setInterval(() => {
                        progress += 10;
                        if (progress > 95) {
                            progress = 95;
                            clearInterval(timer);
                        }
                        nishoBar.style.width = progress + '%';
                        nishoPercent.textContent = progress + '%';
                    }, 50);

                    setTimeout(() => {
                        nishoBar.style.width = '100%';
                        nishoPercent.textContent = '100%';
                        form.submit();
                    }, 520);
                });
            }
        })();
    </script>
@endsection