@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    .lucide-container { 100% margin: 0 auto; padding-top: 20px; }

    .fw-600 { font-weight: 600 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    .upload-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 40px; max-width: 800px; margin: 0 auto; }
    .form-input, .form-select { width: 100%; padding: 14px 20px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 16px; outline: none; background: #f8fafc; transition: 0.3s; color: #0f172a; }
    .form-input:focus, .form-select:focus { border-color: #eab308; background: white; } /* لون أصفر للتعديل */
    
    .btn-submit { background: #eab308; color: white; padding: 15px 40px; border-radius: 8px; border: none; font-size: 18px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; margin-top: 30px; box-shadow: 0 4px 6px rgba(234, 179, 8, 0.2); }
    .btn-submit:hover { background: #ca8a04; transform: translateY(-2px); }

    .file-preview { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; display: flex; align-items: center; gap: 15px; margin-bottom: 25px; }
</style>

<div class="lucide-container">
    <div style="margin-bottom: 35px; text-align: center;">
        <h1 class="fw-900" style="font-size: 32px; color: #1e293b; margin-bottom: 8px;">تعديل بيانات المرفق</h1>
        <p class="fw-600" style="font-size: 16px; color: #64748b;">تحديث مسار الارتباط أو تعديل الملاحظات الخاصة بالملف.</p>
    </div>

    <div class="upload-card">
        
        <div class="file-preview">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
            <div>
                <h4 class="fw-800" style="margin: 0; color: #1e293b;">الملف الحالي المرفوع:</h4>
                <p class="fw-600" style="margin: 0; color: #64748b; font-size: 14px;">{{ basename($attachment->file_path) }}</p>
            </div>
        </div>

        <form action="{{ route('attachments.update', $attachment->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 25px;">
                <label class="fw-800" style="display:block; margin-bottom:10px;">نوع الارتباط (أين تريد حفظ المرفق؟) <span style="color:#ef4444;">*</span></label>
                <select name="attachment_type" id="attachmentType" class="form-select fw-700" required onchange="toggleEntitySelects()">
                    <option value="customer" {{ $attachment->attachment_type == 'customer' ? 'selected' : '' }}>مرفق خاص بعميل</option>
                    <option value="site" {{ $attachment->attachment_type == 'site' ? 'selected' : '' }}>مرفق خاص بموقع (صيانة إضافية)</option>
                    <option value="visit" {{ $attachment->attachment_type == 'visit' ? 'selected' : '' }}>مرفق/صورة خاصة بزيارة مكتملة</option>
                </select>
            </div>

            <div id="customerSelectDiv" style="display:none; margin-bottom: 25px;">
                <label class="fw-800" style="display:block; margin-bottom:10px;">اختر العميل المعني:</label>
                <select name="entity_id_customer" class="form-select fw-600">
                    <option value="">-- اختر العميل --</option>
                    @foreach($customers as $c) 
                        <option value="{{ $c->id }}" {{ ($attachment->attachment_type == 'customer' && $attachment->entity_id == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option> 
                    @endforeach
                </select>
            </div>

            <div id="siteSelectDiv" style="display:none; margin-bottom: 25px;">
                <label class="fw-800" style="display:block; margin-bottom:10px;">اختر الموقع:</label>
                <select name="entity_id_site" class="form-select fw-600">
                    <option value="">-- اختر الموقع --</option>
                    @foreach($sites as $s) 
                        <option value="{{ $s->id }}" {{ ($attachment->attachment_type == 'site' && $attachment->entity_id == $s->id) ? 'selected' : '' }}>{{ $s->site_name }}</option> 
                    @endforeach
                </select>
            </div>

            <div id="visitSelectDiv" style="display:none; margin-bottom: 25px;">
                <label class="fw-800" style="display:block; margin-bottom:10px;">اختر الزيارة المكتملة (موقع وتاريخ):</label>
                <select name="entity_id_visit" class="form-select fw-600">
                    <option value="">-- اختر الزيارة --</option>
                    @foreach($visits as $v) 
                        <option value="{{ $v->id }}" {{ ($attachment->attachment_type == 'visit' && $attachment->entity_id == $v->id) ? 'selected' : '' }}>{{ $v->site->site_name ?? 'بدون موقع' }} - بتاريخ: {{ \Carbon\Carbon::parse($v->scheduled_date)->format('Y-m-d') }}</option> 
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom: 25px;">
                <label class="fw-800" style="display:block; margin-bottom:10px;">ملاحظة أو وصف للملف (اختياري):</label>
                <input type="text" name="notes" class="form-input fw-600" value="{{ $attachment->notes }}" placeholder="عدل الملاحظة هنا...">
            </div>

            <button type="submit" class="btn-submit fw-800">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                حفظ التعديلات
            </button>

            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ route('attachments.index') }}" style="color: #64748b; text-decoration: none;" class="fw-700">إلغاء والعودة للأرشيف</a>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleEntitySelects() {
        let type = document.getElementById('attachmentType').value;
        document.getElementById('customerSelectDiv').style.display = 'none';
        document.getElementById('siteSelectDiv').style.display = 'none';
        document.getElementById('visitSelectDiv').style.display = 'none';
        if(type) { document.getElementById(type + 'SelectDiv').style.display = 'block'; }
    }

    // تشغيل الدالة فور تحميل الصفحة لكي يظهر الحقل الصحيح بناءً على نوع المرفق الحالي
    window.onload = function() {
        toggleEntitySelects();
    };
</script>
@endsection