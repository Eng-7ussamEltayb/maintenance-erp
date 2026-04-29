@extends('layouts.app')

@section('content')
<style>
    @import url('{{ asset("libs/fonts/tajawal/tajawal.css") }}');
    .profile-page { font-family: 'Tajawal', sans-serif; background-color: #f8fafc; min-height: 100vh; }
    .custom-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
    .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; background: #fcfdfe; }
    .form-control:focus { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
    .btn-save { background: #ef4444; color: white; border-radius: 12px; padding: 12px 30px; font-weight: 800; transition: 0.3s; border: none; }
    .btn-save:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3); }
</style>

<div class="container-fluid py-5 profile-page" dir="rtl">
    <div class="row justify-content-center">
        <div class="col-md-7">
            
            <div class="text-center mb-4">
                <div class="d-inline-block p-3 bg-white rounded-circle shadow-sm mb-3">
                    <i class="fas fa-user-edit fa-3x text-danger"></i>
                </div>
                <h2 class="fw-900 text-dark">إعدادات الحساب</h2>
                <p class="text-muted fw-600">تعديل بيانات دخول المهندس م. {{ auth()->user()->name }}</p>
            </div>

            <div class="card custom-card">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('engineer.profile.update') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-800 text-dark">الاسم الكامل</label>
                                <input type="text" name="name" class="form-control fw-600" value="{{ $user->name }}" required>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-800 text-dark">البريد الإلكتروني (اسم المستخدم)</label>
                                <input type="email" name="email" class="form-control fw-600" value="{{ $user->email }}" required>
                            </div>

                            <div class="col-12"><hr class="my-2 opacity-50"></div>

                            <div class="col-12">
                                <p class="fw-800 text-danger mb-1 small"><i class="fas fa-lock me-1"></i> تغيير كلمة المرور</p>
                                <p class="text-muted small mb-3">اترك الحقول فارغة إذا كنت لا تريد تغيير كلمة المرور</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-700 text-dark">كلمة المرور الجديدة</label>
                                <input type="password" name="password" class="form-control shadow-none" placeholder="********">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-700 text-dark">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control shadow-none" placeholder="********">
                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <button type="submit" class="btn-save w-100 shadow-sm">
                                <i class="fas fa-check-circle me-2"></i> حفظ التغييرات الجديدة
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'تمت العملية',
        text: "{{ session('success') }}",
        confirmButtonColor: '#ef4444'
    });
</script>
@endif

@endsection