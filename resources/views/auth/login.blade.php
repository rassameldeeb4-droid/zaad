@extends('layouts.app')

@section('title', 'تسجيل الدخول - زاد')

@section('content')
<section class="auth-page">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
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
                        <h3 class="auth-title text-center mb-4">تسجيل دخول المستخدمين</h3>
                        @if(session('success'))
                            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                        @endif
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">رقم الهاتف</label>
                                <input type="text" name="phone" class="form-control form-control-lg @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">كلمة المرور</label>
                                <input type="password" name="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            @error('phone')
                                <div class="alert alert-danger rounded-3 py-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold">
                                <i class="bi bi-box-arrow-in-left ms-2"></i>دخول
                            </button>
                            <div class="text-center mt-3">
                                <span class="text-muted">ليس لديك حساب؟</span>
                                <a href="{{ route('register') }}" class="text-success fw-bold">إنشاء حساب جديد</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

