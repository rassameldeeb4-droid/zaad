@extends('layouts.app')

@section('title', 'تسجيل جديد - زاد')

@section('content')
<section class="auth-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        @php $logo = siteLogo(); @endphp
                        @if($logo)
                            <img src="{{ $logo }}" alt="زاد" style="max-height:70px;">
                        @else
                            <i class="bi bi-heart-pulse" style="font-size: 3rem; color: #26C6C5;"></i>
                            <h2 class="fw-bold" style="color: #26C6C5;">زاد للخدمات الطبية</h2>
                        @endif
                    </a>
                </div>
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="auth-title text-center mb-4">إنشاء حساب جديد</h3>
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control form-control-lg @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="05xxxxxxxx">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">العمر</label>
                                    <input type="number" name="age" class="form-control form-control-lg @error('age') is-invalid @enderror" value="{{ old('age') }}">
                                    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">النوع</label>
                                    <select name="gender" class="form-select form-select-lg @error('gender') is-invalid @enderror">
                                        <option value="">اختر</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                    </select>
                                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">كلمة المرور <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold">
                                <i class="bi bi-person-plus ms-2"></i>إنشاء حساب
                            </button>
                            <div class="text-center mt-3">
                                <span class="text-muted">لديك حساب بالفعل؟</span>
                                <a href="{{ route('login') }}" class="text-success fw-bold">تسجيل الدخول</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

