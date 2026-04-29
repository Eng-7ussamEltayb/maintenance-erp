@extends('layouts.app')

@section('content')
<link href="{{ asset('libs/select2/css/select2.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('libs/leaflet/leaflet.css') }}" />
<link rel="stylesheet" href="{{ asset('libs/flatpickr/flatpickr.min.css') }}">

<style>
    @import url('{{ asset("libs/fonts/cairo/cairo.css") }}');
    .lucide-container, .lucide-container * { font-family: 'Cairo', sans-serif !important; }
    
    .fw-600 { font-weight: 600 !important; } .fw-700 { font-weight: 700 !important; } .fw-800 { font-weight: 800 !important; } .fw-900 { font-weight: 900 !important; }

    /* 🔴 مقاييس مدمجة جداً (Ultra-Compact) لتناسب شاشة واحدة 🔴 */
    .custom-label { display: block; margin-bottom: 4px; color: #475569; font-weight: 800; font-size: 13px; text-align: right; }
    .custom-input, .custom-select, .custom-textarea { width: 100%; height: 40px; padding: 6px 12px; background-color: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; font-weight: 700; color: #1e293b; transition: all 0.2s ease; outline: none; }
    .custom-textarea { height: auto; min-height: 60px; }
    .custom-input:focus, .custom-select:focus, .custom-textarea:focus { border-color: #8b0000; background-color: #ffffff; box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1); }
    .field-required { color: #dc2626; }
    
    /* صناديق التجميع للتواريخ والزيارات */
    .group-box { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; height: 100%; }
    .group-title { font-size: 14px; font-weight: 900; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; padding-bottom: 8px; border-bottom: 1px dashed #e2e8f0; }

    /* العناوين الفاصلة مساحتها أصغر */
    .section-divider { display: flex; align-items: center; gap: 10px; margin: 15px 0 10px 0; }
    .section-divider h4 { margin: 0; color: #8b0000; font-weight: 900; font-size: 15px; }
    .section-divider .line { flex-grow: 1; height: 1px; background: dashed 1px #cbd5e1; }
    .section-icon { width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; }

    /* Select2 ليتطابق مع الارتفاع الجديد (40px) */
    .searchable-select { width: 100%; }
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single { height: 40px !important; border: 1px solid #cbd5e1 !important; border-radius: 6px !important; background-color: #f8fafc !important; display: flex; align-items: center; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { font-weight: 700; color: #1e293b; font-size: 14px; padding-right: 10px; line-height: 38px !important; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px !important; left: 10px !important; right: auto !important; }
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default.select2-container--focus .select2-selection--single { border-color: #8b0000 !important; box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1) !important; }

    /* زر الخريطة */
    .map-btn-group { display: flex; align-items: stretch; gap: 8px; }
    .map-btn { white-space: nowrap; padding: 0 15px; font-size: 13px; border-radius: 6px; font-weight: 800; display: flex; align-items: center; gap: 6px; transition: 0.2s; }
    .phone-toggle { display: flex; align-items: center; gap: 8px; margin-top: 8px; color: #475569; font-size: 12px; font-weight: 800; }
    .phone-toggle input { width: 16px; height: 16px; accent-color: #8b0000; }

    /* المودال الزجاجي للخريطة */
    .glass-modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 2000; display: none; justify-content: center; align-items: center; }
    .glass-modal-content { background: #ffffff; padding: 20px; border-radius: 12px; width: 100%; max-width: 800px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); animation: modalIn 0.2s ease; }
    @keyframes modalIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    .map-search-row { display: grid; grid-template-columns: 1fr auto; gap: 10px; margin-bottom: 12px; }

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
    .nisho-track { width: 100%; height: 8px; background: #eef2f7; border-radius: 999px; overflow: hidden; border: 1px solid #e2e8f0; }
    .nisho-bar { width: 0; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #8b0000 0%, #dc2626 100%); transition: width .15s linear; }
    .nisho-note { margin-top: 8px; color: #475569; font-size: 12px !important; }
    @keyframes nishoIn { from { opacity: 0; transform: translateY(6px) scale(0.98);} to { opacity: 1; transform: translateY(0) scale(1);} }

    @media (max-width: 768px) {
        .map-search-row { grid-template-columns: 1fr; }
    }
</style>

<div class="container-fluid py-3 min-vh-100 lucide-container" style="background-color: #f1f5f9;" dir="rtl">
    
    <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-900 mb-0" style="color: #0f172a; font-size: 1.5rem;">إضافة موقع عمل جديد</h2>
            <div style="width: 2px; height: 18px; background-color: #cbd5e1;"></div>
            <p class="mb-0 fw-800 text-muted" style="font-size: 12px;">تسجيل الموقع وتفاصيل العقد</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-2 fw-800 border-0 shadow-sm py-2 px-3 mb-2" style="background-color: #fee2e2; color: #991b1b; font-size: 13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm bg-white w-100" style="border-radius: 10px;">
        <div class="card-body p-3">
            <form id="createSiteForm" action="{{ route('sites.store') }}" method="POST" novalidate>
                @csrf

                <div class="section-divider mt-0">
                    <div class="section-icon" style="background: #fee2e2; color: #8b0000;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div>
                    <h4>البيانات الأساسية</h4>
                    <div class="line"></div>
                </div>

                <div class="row mb-2 g-3">
                    <div class="col-md-4">
                        <label class="custom-label">اسم العميل (المالك) <span class="text-danger">*</span></label>
                        @if($customers->isEmpty())
                            <div class="d-flex justify-content-between align-items-center p-2 rounded-2" style="background: #fee2e2; border: 1px solid #f87171;">
                                <span class="fw-800" style="color: #991b1b; font-size: 12px;">⚠️ لا يوجد عملاء</span>
                                <a href="{{ route('customers.create') }}" class="btn btn-sm text-white fw-bold" style="background: #8b0000; font-size: 11px;">إضافة ➔</a>
                            </div>
                        @else
                            <select name="customer_id" class="searchable-select" required>
                                <option value="">-- ابحث واختر العميل --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" data-phone="{{ $customer->phone }}" {{ (string) old('customer_id') === (string) $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label class="custom-label">اسم الموقع / المشروع <span class="text-danger">*</span></label>
                        <input type="text" name="site_name" value="{{ old('site_name') }}" class="custom-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="custom-label">رقم تواصل مسؤول الموقع <span class="text-danger">*</span></label>
                        <input type="text" id="manager_phone" name="manager_phone" value="{{ old('manager_phone') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="custom-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" required>
                        <label class="phone-toggle">
                            <input type="checkbox" id="useCustomerPhone">
                            استخدام رقم العميل تلقائياً إذا لم يوجد رقم مسؤول الموقع
                        </label>
                    </div>
                </div>

                <div class="section-divider">
                    <div class="section-icon" style="background: #e0e7ff; color: #4338ca;"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg></div>
                    <h4 style="color: #4338ca;">الموقع الجغرافي وطبيعة العمل</h4>
                    <div class="line"></div>
                </div>

                <div class="row mb-3 g-3">
                    <div class="col-md-8">
                        <label class="custom-label">الموقع الجغرافي (رابط أو إحداثيات أو من الخريطة)</label>
                        <div class="map-btn-group">
                            <input type="text" id="google_maps_link" name="google_maps_link" value="{{ old('google_maps_link') }}" class="custom-input bg-light" style="color: #64748b;">
                            <button type="button" onclick="openMapModal()" class="btn text-white map-btn shadow-sm" style="background-color: #4338ca;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"></polygon><line x1="9" y1="3" x2="9" y2="21"></line><line x1="15" y1="3" x2="15" y2="21"></line></svg>
                                افتح الخريطة
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="custom-label">نوع العقد / العمل <span class="text-danger">*</span></label>
                        <select id="work_type" name="work_type" onchange="toggleWorkFields()" class="custom-select" required>
                            <option value="">اختر نوع العقد / العمل</option>
                            <option value="maintenance" {{ old('work_type') === 'maintenance' ? 'selected' : '' }}>صيانة دورية</option>
                            <option value="additional" {{ old('work_type') === 'additional' ? 'selected' : '' }}>أعمال إضافية / مشاريع</option>
                        </select>
                    </div>
                </div>

                <div id="maintenance_fields" class="row g-3 mb-2" style="display: none;">
                    <div class="col-md-6">
                        <div class="group-box bg-light border-0">
                            <div class="group-title" style="color: #3b82f6;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                فترات العقد
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="custom-label">تاريخ البداية <span class="text-danger">*</span></label>
                                    <input type="text" id="contract_start" name="contract_start" value="{{ old('contract_start') }}" class="custom-input custom-date bg-white maintenance-required">
                                </div>
                                <div class="col-6">
                                    <label class="custom-label">تاريخ النهاية <span class="text-danger">*</span></label>
                                    <input type="text" id="contract_end" name="contract_end" value="{{ old('contract_end') }}" class="custom-input custom-date bg-white maintenance-required">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="group-box bg-light border-0">
                            <div class="group-title" style="color: #f59e0b;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                                حصة الزيارات
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="custom-label">الدورية (الروتينية) <span class="text-danger">*</span></label>
                                    <input type="number" min="0" name="routine_visits" value="{{ old('routine_visits') }}" class="custom-input bg-white maintenance-required">
                                </div>
                                <div class="col-6">
                                    <label class="custom-label">الطوارئ المسموحة <span class="text-danger">*</span></label>
                                    <input type="number" min="0" name="emergency_visits" value="{{ old('emergency_visits') }}" class="custom-input bg-white maintenance-required">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="additional_fields" class="row g-3 mb-2" style="display: none;">
                    <div class="col-12">
                        <div class="group-box bg-light border-0" style="border-right: 4px solid #8b0000 !important;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="custom-label">وصف العمل الإضافي <span class="text-danger">*</span></label>
                                    <textarea name="work_description" class="custom-textarea bg-white additional-required">{{ old('work_description') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="custom-label">تاريخ البدء <span class="text-danger">*</span></label>
                                            <input type="text" name="work_start" value="{{ old('work_start') }}" class="custom-input custom-date bg-white additional-required">
                                        </div>
                                        <div class="col-6">
                                            <label class="custom-label">المتوقع للإنهاء <span class="text-danger">*</span></label>
                                            <input type="text" name="expected_end" value="{{ old('expected_end') }}" class="custom-input custom-date bg-white additional-required">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 mt-2 border-top">
                    <a href="{{ route('sites.index') }}" class="btn bg-light border fw-800 text-muted px-4 py-2 rounded-2" style="font-size: 13px;">إلغاء</a>
                    <button id="saveSiteBtn" type="submit" class="btn text-white fw-900 px-5 py-2 rounded-2 d-flex align-items-center gap-2" style="background-color: #8b0000; font-size: 14px; border: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        حفظ وإنشاء الموقع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="nisho-overlay" id="nishoOverlay">
    <div class="nisho-box">
        <h4 class="nisho-title fw-800">جاري حفظ بيانات الموقع...</h4>
        <p class="nisho-sub fw-600">يتم تجهيز العملية</p>
        <div class="nisho-track"><div class="nisho-bar" id="nishoBar"></div></div>
        <p class="nisho-note fw-700" id="nishoPercent">0%</p>
    </div>
</div>

<div id="mapModal" class="glass-modal">
    <div class="glass-modal-content">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-900 mb-0" style="color: #111827; font-size: 16px;">تحديد الموقع على الخريطة</h5>
            <button type="button" class="btn-close shadow-none" onclick="closeMapModal()"></button>
        </div>
        <div class="map-search-row">
            <input type="text" id="mapSearchInput" class="custom-input" placeholder="ابحث عن مدينة، حي، أو عنوان...">
            <button type="button" onclick="searchMapLocation()" class="btn text-white fw-800 px-3" style="background:#0f766e; border-radius: 6px;">بحث</button>
        </div>
        <div id="map" style="height: 350px; width: 100%; border-radius: 8px; margin-bottom: 12px; border: 1px solid #cbd5e1; z-index: 1;"></div>
        <div class="d-flex justify-content-end gap-2">
            <button type="button" onclick="closeMapModal()" class="btn bg-light border fw-800 px-4 py-1 rounded-2" style="font-size: 13px;">إلغاء</button>
            <button type="button" onclick="confirmLocation()" class="btn text-white fw-900 px-4 py-1 rounded-2" style="background-color: #10b981; font-size: 13px;">تأكيد الإحداثيات ✔</button>
        </div>
    </div>
</div>

<script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('libs/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('libs/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('libs/flatpickr/ar.js') }}"></script>
<script src="{{ asset('libs/sweetalert2/sweetalert2.all.min.js') }}"></script>

<script>
    let map, marker, selectedLat = null, selectedLng = null;
    let contractStartPicker = null;
    let contractEndPicker = null;
    let contractEndManual = false;
    let autoUpdatingContractEnd = false;
    let submittingSiteForm = false;

    $(document).ready(function() {
        $('.searchable-select').select2({
            width: '100%',
            dir: 'rtl',
            placeholder: '-- ابحث واختر العميل --',
            language: { noResults: function () { return 'لم يتم العثور على بيانات'; } }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        flatpickr('.custom-date', { dateFormat: 'd/m/Y', locale: 'ar', disableMobile: true });
        contractStartPicker = document.getElementById('contract_start')?._flatpickr || null;
        contractEndPicker = document.getElementById('contract_end')?._flatpickr || null;

        const form = document.getElementById('createSiteForm');
        const customerSelect = document.querySelector('select[name="customer_id"]');
        const managerPhoneInput = document.getElementById('manager_phone');
        const useCustomerPhoneCheckbox = document.getElementById('useCustomerPhone');
        const workTypeSelect = document.getElementById('work_type');
        const contractStartInput = document.getElementById('contract_start');
        const contractEndInput = document.getElementById('contract_end');
        const mapSearchInput = document.getElementById('mapSearchInput');

        toggleWorkFields();

        workTypeSelect.addEventListener('change', toggleWorkFields);

        if (customerSelect && useCustomerPhoneCheckbox && managerPhoneInput) {
            customerSelect.addEventListener('change', syncCustomerPhone);
            useCustomerPhoneCheckbox.addEventListener('change', syncCustomerPhone);
            managerPhoneInput.addEventListener('input', function () {
                if (!useCustomerPhoneCheckbox.checked) {
                    managerPhoneInput.readOnly = false;
                }
                managerPhoneInput.setCustomValidity('');
            });
        }

        if (contractStartInput) {
            contractStartInput.addEventListener('change', function () {
                contractEndManual = false;
                updateContractEndDate();
            });
        }

        if (contractEndInput) {
            contractEndInput.addEventListener('input', function () {
                if (!autoUpdatingContractEnd) {
                    contractEndManual = true;
                }
            });
            contractEndInput.addEventListener('change', function () {
                if (!autoUpdatingContractEnd) {
                    contractEndManual = true;
                }
            });
        }

        if (mapSearchInput) {
            mapSearchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    searchMapLocation();
                }
            });
        }

        attachArabicValidation(form);

        form.addEventListener('submit', function (event) {
            setConditionalRequirements();
            syncCustomerPhone();

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
                return;
            }

            if (submittingSiteForm) {
                event.preventDefault();
                return;
            }

            event.preventDefault();
            submittingSiteForm = true;
            showNishoAndSubmit(form);
        });

        updateContractEndDate();
        syncCustomerPhone();
    });

    function toggleWorkFields() {
        const type = document.getElementById('work_type').value;
        document.getElementById('maintenance_fields').style.display = type === 'maintenance' ? 'flex' : 'none';
        document.getElementById('additional_fields').style.display = type === 'additional' ? 'flex' : 'none';
        setConditionalRequirements();
        if (type === 'maintenance') {
            updateContractEndDate();
        }
    }

    function setConditionalRequirements() {
        const type = document.getElementById('work_type').value;
        document.querySelectorAll('.maintenance-required').forEach(function (field) {
            field.required = type === 'maintenance';
        });
        document.querySelectorAll('.additional-required').forEach(function (field) {
            field.required = type === 'additional';
        });
    }

    function syncCustomerPhone() {
        const customerSelect = document.querySelector('select[name="customer_id"]');
        const managerPhoneInput = document.getElementById('manager_phone');
        const useCustomerPhoneCheckbox = document.getElementById('useCustomerPhone');

        if (!customerSelect || !managerPhoneInput || !useCustomerPhoneCheckbox) {
            return;
        }

        managerPhoneInput.setCustomValidity('');

        if (!useCustomerPhoneCheckbox.checked) {
            managerPhoneInput.readOnly = false;
            return;
        }

        const selectedOption = customerSelect.options[customerSelect.selectedIndex];
        const customerPhone = selectedOption ? (selectedOption.dataset.phone || '').trim() : '';

        if (!customerPhone) {
            useCustomerPhoneCheckbox.checked = false;
            managerPhoneInput.readOnly = false;
            Swal.fire({
                icon: 'warning',
                title: 'رقم العميل غير متوفر',
                text: 'العميل المحدد لا يحتوي على رقم هاتف محفوظ. أدخل الرقم يدويًا.',
                confirmButtonColor: '#8b0000'
            });
            return;
        }

        managerPhoneInput.value = customerPhone.replace(/[^0-9]/g, '');
        managerPhoneInput.readOnly = true;
    }

    function parseArabicDate(dateString) {
        if (!dateString || !dateString.includes('/')) {
            return null;
        }

        const parts = dateString.split('/').map(Number);
        if (parts.length !== 3 || parts.some(Number.isNaN)) {
            return null;
        }

        const [day, month, year] = parts;
        return new Date(year, month - 1, day);
    }

    function formatArabicDate(date) {
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }

    function updateContractEndDate() {
        if (document.getElementById('work_type').value !== 'maintenance') {
            return;
        }

        const contractStartInput = document.getElementById('contract_start');
        const contractEndInput = document.getElementById('contract_end');

        if (!contractStartInput || !contractEndInput) {
            return;
        }

        const startDate = parseArabicDate(contractStartInput.value);
        if (!startDate || (contractEndManual && contractEndInput.value.trim() !== '')) {
            return;
        }

        const calculatedEnd = new Date(startDate);
        calculatedEnd.setFullYear(calculatedEnd.getFullYear() + 1);
        calculatedEnd.setDate(calculatedEnd.getDate() - 1);

        autoUpdatingContractEnd = true;
        if (contractEndPicker) {
            contractEndPicker.setDate(calculatedEnd, true, 'd/m/Y');
        } else {
            contractEndInput.value = formatArabicDate(calculatedEnd);
        }
        autoUpdatingContractEnd = false;
    }

    function attachArabicValidation(form) {
        if (!form) {
            return;
        }

        const messageMap = {
            customer_id: 'يرجى اختيار العميل.',
            site_name: 'يرجى إدخال اسم الموقع أو المشروع.',
            manager_phone: 'يرجى إدخال رقم تواصل مسؤول الموقع.',
            work_type: 'يرجى اختيار نوع العقد أو العمل.',
            contract_start: 'يرجى تحديد تاريخ بداية العقد.',
            contract_end: 'يرجى تحديد تاريخ نهاية العقد.',
            routine_visits: 'يرجى إدخال عدد الزيارات الدورية.',
            emergency_visits: 'يرجى إدخال عدد زيارات الطوارئ.',
            work_description: 'يرجى كتابة وصف العمل الإضافي.',
            work_start: 'يرجى تحديد تاريخ بدء العمل الإضافي.',
            expected_end: 'يرجى تحديد التاريخ المتوقع للإنهاء.'
        };

        form.querySelectorAll('input, select, textarea').forEach(function (field) {
            field.addEventListener('invalid', function () {
                field.setCustomValidity(messageMap[field.name] || 'يرجى تعبئة هذا الحقل بشكل صحيح.');
            });

            field.addEventListener('input', function () {
                field.setCustomValidity('');
            });

            field.addEventListener('change', function () {
                field.setCustomValidity('');
            });
        });
    }

    function showNishoAndSubmit(form) {
        const overlay = document.getElementById('nishoOverlay');
        const bar = document.getElementById('nishoBar');
        const percent = document.getElementById('nishoPercent');
        const saveButton = document.getElementById('saveSiteBtn');

        overlay.classList.add('active');
        saveButton.disabled = true;

        let progress = 0;
        const interval = setInterval(function () {
            progress = Math.min(progress + 8, 96);
            bar.style.width = `${progress}%`;
            percent.textContent = `${progress}%`;
        }, 60);

        setTimeout(function () {
            clearInterval(interval);
            bar.style.width = '100%';
            percent.textContent = '100%';
            form.submit();
        }, 900);
    }

    function openMapModal() {
        document.getElementById('mapModal').style.display = 'flex';
        const currentLocation = document.getElementById('google_maps_link').value.trim();
        if (!map) {
            map = L.map('map').setView([24.7136, 46.6753], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            map.on('click', function(e) {
                selectedLat = e.latlng.lat; selectedLng = e.latlng.lng;
                if (marker) map.removeLayer(marker);
                marker = L.marker([selectedLat, selectedLng]).addTo(map);
            });
        } else {
            setTimeout(() => map.invalidateSize(), 200);
        }

        const existingCoordinates = extractLatLng(currentLocation);
        if (existingCoordinates) {
            selectedLat = existingCoordinates.lat;
            selectedLng = existingCoordinates.lng;
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([selectedLat, selectedLng]).addTo(map);
            map.setView([selectedLat, selectedLng], 14);
        }
    }
    function closeMapModal() { document.getElementById('mapModal').style.display = 'none'; }
    function confirmLocation() {
        if (selectedLat && selectedLng) {
            document.getElementById('google_maps_link').value = `https://maps.google.com/?q=${selectedLat},${selectedLng}`;
            closeMapModal();
        } else {
            Swal.fire({ icon: 'error', title: 'تنبيه', text: 'حدد الموقع على الخريطة أولاً.', confirmButtonColor: '#8b0000' });
        }
    }

    function extractLatLng(value) {
        if (!value) {
            return null;
        }

        const match = value.match(/(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)/);
        if (!match) {
            return null;
        }

        return {
            lat: parseFloat(match[1]),
            lng: parseFloat(match[2])
        };
    }

    async function searchMapLocation() {
        const query = document.getElementById('mapSearchInput').value.trim();

        if (!query) {
            Swal.fire({ icon: 'warning', title: 'اكتب موقعًا للبحث', text: 'أدخل مدينة أو حي أو عنوان ثم اضغط بحث.', confirmButtonColor: '#8b0000' });
            return;
        }

        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}`, {
                headers: { 'Accept-Language': 'ar' }
            });
            const results = await response.json();

            if (!Array.isArray(results) || !results.length) {
                Swal.fire({ icon: 'info', title: 'لا توجد نتائج', text: 'جرّب كتابة اسم أدق للموقع أو الحي.', confirmButtonColor: '#8b0000' });
                return;
            }

            selectedLat = parseFloat(results[0].lat);
            selectedLng = parseFloat(results[0].lon);

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([selectedLat, selectedLng]).addTo(map);
            map.setView([selectedLat, selectedLng], 15);
        } catch (error) {
            Swal.fire({ icon: 'error', title: 'تعذر البحث في الخريطة', text: 'تحقق من الاتصال بالإنترنت ثم أعد المحاولة.', confirmButtonColor: '#8b0000' });
        }
    }
</script>
@endsection