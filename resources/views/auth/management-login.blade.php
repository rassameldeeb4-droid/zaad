@extends('layouts.app')

@section('title', 'دخول الإدارة - زاد')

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
                            <i class="bi bi-shield-lock" style="font-size: 3rem; color: #1e293b;"></i>
                            <h2 class="fw-bold" style="color: #1e293b;">لوحة الإدارة</h2>
                        @endif
                    </a>
                </div>
                <div class="card auth-card">
                    <div class="card-body">
                        <h3 class="auth-title text-center mb-4">دخول الإدارة</h3>
                        <p class="text-muted text-center">هذه الصفحة مخصصة للأدمن والمشرفين والموظفين</p>
                        @if(session('success'))
                            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                        @endif
                        <form action="{{ route('management.login') }}" method="POST">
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
                            <button type="submit" class="btn btn-dark w-100 btn-lg rounded-pill fw-bold">
                                <i class="bi bi-shield-lock ms-2"></i>دخول
                            </button>
                            <div class="text-center mt-3">
                                <a href="{{ route('login') }}" class="text-muted">دخول المستخدمين</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

