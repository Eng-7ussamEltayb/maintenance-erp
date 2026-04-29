@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    
    .lucide-container { width: 100%; margin: 0 auto; padding-top: 20px; }
    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; }
    .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    .pg-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    .table-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 40px; margin-bottom: 30px; }

    .form-label { display: block; margin-bottom: 10px; color: #1e293b; font-weight: 800; }
    .form-input, .form-select { width: 100%; padding: 15px 20px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 16px; outline: none; background: #f8fafc; transition: 0.3s; color: #0f172a; font-weight: 700; }
    .form-input:focus, .form-select:focus { border-color: #3b82f6; background: white; }
    
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 25px; }

    /* تصميم صندوق بيانات العميل الشامل */
    .info-box { background: #eff6ff; border: 1px dashed #3b82f6; border-radius: 8px; padding: 20px; margin-top: 15px; display: none; transition: 0.3s; }
    .info-list { margin: 0; padding-right: 20px; color: #2563eb; font-size: 14px; font-weight: 700; list-style-type: disc; margin-top: 10px;}
    .info-list li { margin-bottom: 5px; }

    .file-upload-wrapper { border: 2px dashed #cbd5e1; padding: 50px 20px; text-align: center; border-radius: 12px; background: #f8fafc; margin-top: 10px; margin-bottom: 30px; transition: 0.3s; cursor: pointer; }
    .file-upload-wrapper:hover { border-color: #3b82f6; background: #eff6ff; }
    .quota-alert {
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 800;
    }
    .quota-alert.info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
    .quota-alert.danger { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
    
    .btn-submit { background: #3b82f6; color: white; padding: 16px 40px; border-radius: 8px; border: none; font-size: 18px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; font-weight: 900; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2); }
    .btn-submit:hover { background: #2563eb; transform: translateY(-2px); }
    .btn-submit:disabled { background: #94a3b8; cursor: not-allowed; box-shadow: none; transform: none; }

    .spinner { display: none; width: 22px; height: 22px; border: 3px solid rgba(255, 255, 255, 0.3); border-radius: 50%; border-top-color: white; animation: spin 1s ease-in-out infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

<div class="lucide-container">
    <div class="pg-header">
        <div>
            <h1 class="fw-900" style="font-size: 32px; color: #1e293b; margin-bottom: 8px;">إرفاق ملف جديد</h1>
            <p class="fw-600" style="font-size: 16px; color: #64748b;">قم برفع الصور أو تقارير الـ PDF وربطها بالكيان المناسب في النظام.</p>
        </div>
        <a href="{{ route('attachments.index') }}" style="background: white; border: 2px solid #e2e8f0; color: #1e293b; padding: 10px 25px; border-radius: 8px; text-decoration: none; font-weight: 800; display: flex; align-items: center; gap: 8px; transition: 0.2s;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            العودة للأرشيف
        </a>
    </div>

    <div class="table-card">
        @if(($quotaStats['is_full'] ?? false) === true)
            <div class="quota-alert danger">السعة ممتلئة بالكامل (المستخدم {{ $quotaStats['used_human'] }} من أصل {{ $quotaStats['total_human'] }}). لا يمكن رفع أي مرفق جديد حالياً.</div>
        @else
            <div class="quota-alert info">المحجوز حالياً: {{ $quotaStats['used_human'] }} | المتبقي: {{ $quotaStats['remaining_human'] }} | السعة الكلية: {{ $quotaStats['total_human'] }}</div>
        @endif

        <form id="attachmentForm" action="{{ route('attachments.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return startLoading(event)">
            @csrf
            
            <div class="form-row">
                
                <div>
                    <label class="form-label">نوع الارتباط (أين تريد حفظ المرفق؟) <span style="color:#ef4444;">*</span></label>
                    <select name="attachment_type" id="attachmentType" class="form-select" required onchange="toggleEntitySelects()">
                        <option value="">-- اضغط لاختيار النوع --</option>
                        <option value="customer">مرفق خاص بعميل</option>
                        <option value="site">مشاريع إضافية / موقع</option>
                    </select>
                </div>

                <div id="customerSelectDiv" style="display:none;">
                    <label class="form-label">اختر العميل: <span style="color:#ef4444;">*</span></label>
                    <select name="entity_id_customer" id="customerSelect" class="form-select" onchange="updateCustomerInfo()">
                        <option value="">-- اختر العميل --</option>
                        @foreach($customers as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                    </select>

                    <div id="customerDetailsBox" class="info-box">
                        <div style="display: flex; gap: 40px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 200px;">
                                <label style="color: #1e3a8a; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                                    📍 المواقع المسجلة للعميل:
                                </label>
                                <ul id="infoSitesList" class="info-list"></ul>
                            </div>
                            <div style="flex: 1; min-width: 200px;">
                                <label style="color: #1e3a8a; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                                    ✅ الزيارات المكتملة المسجلة:
                                </label>
                                <ul id="infoVisitsList" class="info-list"></ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="siteSelectDiv" style="display:none;">
                    <label class="form-label">اختر المشروع / الموقع: <span style="color:#ef4444;">*</span></label>
                    <select name="entity_id_site" id="siteSelect" class="form-select">
                        <option value="">-- اختر المشروع --</option>
                        @foreach($sites as $s) <option value="{{ $s->id }}">{{ $s->site_name }}</option> @endforeach
                    </select>
                </div>

            </div>

            <div style="margin-top: 10px;">
                <label class="form-label">ملاحظة أو وصف للملف (اختياري):</label>
                <input type="text" name="notes" class="form-input" placeholder="مثال: صورة توضح تغيير القطعة بعد الصيانة...">
            </div>

            <div class="file-upload-wrapper" onclick="{{ ($quotaStats['is_full'] ?? false) ? 'return false;' : "document.getElementById('fileInput').click()" }}" style="{{ ($quotaStats['is_full'] ?? false) ? 'opacity:.6;cursor:not-allowed;' : '' }}">
                <svg width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" style="margin-bottom: 15px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                <h3 class="fw-900" style="color: #1e293b; margin-bottom: 8px;">اضغط هنا لاختيار الملف من جهازك</h3>
                <p class="fw-700" style="color: #64748b; font-size: 15px;">الصيغ المسموحة: PDF, JPG, PNG (بحد أقصى 5MB)</p>
                <input type="file" name="file" id="fileInput" required accept=".pdf, .jpg, .jpeg, .png" style="display: none;" onchange="showFileName(this)" {{ ($quotaStats['is_full'] ?? false) ? 'disabled' : '' }}>
            </div>
            
            <div id="fileNameDisplay" class="fw-800" style="margin-bottom: 20px; color: #10b981; font-size: 16px; display: none; background: #d1fae5; padding: 10px; border-radius: 8px; text-align: center;"></div>

            <button type="submit" id="submitBtn" class="btn-submit" {{ ($quotaStats['is_full'] ?? false) ? 'disabled' : '' }}>
                <span id="btnText">رفع واعتماد الملف</span>
                <div id="loadingSpinner" class="spinner"></div>
            </button>
        </form>
    </div>
</div>

<script>
    // جلب المواقع والزيارات من قاعدة البيانات
    const sitesData = @json($sites);
    const visitsData = @json($visits);

    // دالة التبديل لإظهار الحقل المناسب بناءً على نوع الارتباط
    function toggleEntitySelects() {
        let type = document.getElementById('attachmentType').value;
        
        let customerDiv = document.getElementById('customerSelectDiv');
        let customerInput = document.getElementById('customerSelect');
        
        let siteDiv = document.getElementById('siteSelectDiv');
        let siteInput = document.getElementById('siteSelect');
        
        let detailsBox = document.getElementById('customerDetailsBox');

        // إخفاء الجميع أولاً
        customerDiv.style.display = 'none';
        siteDiv.style.display = 'none';
        detailsBox.style.display = 'none';
        customerInput.removeAttribute('required');
        siteInput.removeAttribute('required');

        // إظهار الحقل المطلوب فقط
        if(type === 'customer') {
            customerDiv.style.display = 'block'; 
            customerInput.setAttribute('required', 'required');
            updateCustomerInfo(); // تحديث البيانات إذا كان العميل مختاراً مسبقاً
        } else if(type === 'site') {
            siteDiv.style.display = 'block'; 
            siteInput.setAttribute('required', 'required');
        }
    }

    // دالة جلب وعرض المواقع والزيارات للعميل
    function updateCustomerInfo() {
        let customerId = document.getElementById('customerSelect').value;
        let detailsBox = document.getElementById('customerDetailsBox');
        let sitesList = document.getElementById('infoSitesList');
        let visitsList = document.getElementById('infoVisitsList');

        if (!customerId) {
            detailsBox.style.display = 'none';
            return;
        }

        // فلترة المواقع والزيارات الخاصة بهذا العميل
        let customerSites = sitesData.filter(s => s.customer_id == customerId);
        let customerVisits = visitsData.filter(v => {
            return (v.customer_id == customerId) || (v.site && v.site.customer_id == customerId);
        });

        // 1. عرض المواقع المسجلة
        sitesList.innerHTML = '';
        if (customerSites.length > 0) {
            customerSites.forEach(s => {
                sitesList.innerHTML += `<li>${s.site_name}</li>`;
            });
        } else {
            sitesList.innerHTML = '<li><span style="color:#94a3b8;">لا توجد مواقع مسجلة</span></li>';
        }

        // 2. عرض الزيارات المكتملة
        visitsList.innerHTML = '';
        if (customerVisits.length > 0) {
            customerVisits.forEach(v => {
                let siteName = v.site ? v.site.site_name : 'بدون مشروع';
                let date = v.scheduled_date ? v.scheduled_date.substring(0,10) : '';
                visitsList.innerHTML += `<li>${siteName} <small style="color:#64748b;">(${date})</small></li>`;
            });
        } else {
            visitsList.innerHTML = '<li><span style="color:#94a3b8;">لا توجد زيارات مسجلة</span></li>';
        }

        // إظهار صندوق المعلومات
        detailsBox.style.display = 'block';
    }

    // عرض اسم الملف بعد الاختيار
    function showFileName(input) {
        let display = document.getElementById('fileNameDisplay');
        if (input.files && input.files[0]) {
            display.innerText = "✅ ملفك الجاهز للرفع: " + input.files[0].name;
            display.style.display = 'block';
        } else {
            display.style.display = 'none';
        }
    }

    // زر التحميل لمنع تكرار الإرسال
    function startLoading(event) {
        if(!document.getElementById('attachmentForm').checkValidity()) return false;
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('btnText').innerText = 'جاري رفع الملف...';
        document.getElementById('loadingSpinner').style.display = 'block';
        return true;
    }
</script>
@endsection