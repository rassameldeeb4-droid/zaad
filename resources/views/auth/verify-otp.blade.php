@extends('layouts.app')

@section('title', 'التحقق من رقم الهاتف - زاد')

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
                        @endif
                    </a>
                </div>
                <div class="card auth-card">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-shield-check" style="font-size: 4rem; color: #26C6C5;"></i>
                        <h3 class="auth-title mb-4">التحقق من رقم الهاتف</h3>
                        <p class="text-muted mb-4">تم إرسال رمز التحقق إلى رقم هاتفك. يرجى إدخال الرمز أدناه.</p>

                        @if(session('success'))
                            <div class="alert alert-success rounded-3">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('otp.verify') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <input type="text" name="code" class="form-control form-control-lg text-center @error('code') is-invalid @enderror" placeholder="000000" maxlength="6" required style="font-size: 2rem; letter-spacing: 10px; direction: ltr;">
                                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold mb-3">
                                <i class="bi bi-check-lg ms-2"></i>تحقق
                            </button>
                        </form>

                        <form action="{{ route('otp.resend') }}" method="POST" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-link text-decoration-none text-muted">
                                <i class="bi bi-arrow-clockwise ms-1"></i>إعادة إرسال الرمز
                            </button>
                        </form>

                        <div class="mt-3">
                            <a href="{{ route('logout') }}" class="text-danger small"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                العودة إلى تسجيل الدخول
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

