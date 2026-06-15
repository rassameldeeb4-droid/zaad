@extends('layouts.app')

@section('title', 'الإعدادات العامة - زاد')

@push('styles')
<style>
    .container-custom { max-width: 600px; }
    .card-settings { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .card-settings .card-header { background: #26C6C5; color: #fff; border-radius: 12px 12px 0 0; padding: 15px 20px; font-size: 18px; border: 0; }
    .btn-save { background: #26C6C5; color: #fff; border: none; }
    .btn-save:hover { background: #00ACC1; color: #fff; }
</style>
@endpush

@section('content')
<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ url('/admin/settings') }}">
        @csrf
        @method('PUT')

        <div class="card card-settings">
            <div class="card-header">إعدادات WhatsApp API</div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label">مفتاح API (WhatsApp)</label>
                    <input type="text" name="api_key" class="form-control" value="{{ old('api_key', $config->api_key) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">رابط API (WhatsApp)</label>
                    <input type="url" name="api_url" class="form-control" value="{{ old('api_url', $config->api_url) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">معرف رقم الهاتف</label>
                    <input type="text" name="phone_number_id" class="form-control" value="{{ old('phone_number_id', $config->phone_number_id) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم هاتف الإدارة (لإشعارات الطلبات)</label>
                    <input type="text" name="admin_phone" class="form-control" value="{{ old('admin_phone', $config->admin_phone) }}" placeholder="05xxxxxxxx">
                    <small class="text-muted">سيتم إرسال إشعارات الطلبات الجديدة لهذا الرقم</small>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ $config->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">تفعيل</label>
                </div>
            </div>
        </div>

        <div class="card card-settings">
            <div class="card-header">إعدادات API OTP</div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label">مفتاح API (OTP)</label>
                    <input type="text" name="otp_api_key" class="form-control" value="{{ old('otp_api_key', $config->otp_api_key) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">رابط API (OTP)</label>
                    <input type="url" name="otp_api_url" class="form-control" value="{{ old('otp_api_url', $config->otp_api_url) }}">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-save w-100 mb-4">حفظ جميع الإعدادات</button>
    </form>

    <div class="card card-settings">
        <div class="card-header">شعار الموقع</div>
        <div class="card-body p-4 text-center">
            @if($logo)
                <img src="{{ asset('storage/' . $logo) }}" alt="شعار الموقع" class="mb-3" style="max-height:100px;">
                <br>
                <form method="POST" action="{{ url('/admin/settings/logo/remove') }}" style="display:inline">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm">حذف الشعار</button>
                </form>
            @else
                <p class="text-muted mb-3">لا يوجد شعار مرفوع</p>
            @endif
            <hr>
            <form method="POST" action="{{ url('/admin/settings/logo') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">رفع شعار جديد</label>
                    <input type="file" name="logo" class="form-control" accept="image/*" required>
                    <small class="text-muted">jpg, jpeg, png, webp (حد أقصى 2MB)</small>
                </div>
                <button type="submit" class="btn btn-save">رفع الشعار</button>
            </form>
        </div>
    </div>

    <div class="text-center mb-4">
        <a href="/admin" class="text-muted">العودة للوحة التحكم</a>
    </div>
</div>
@endsection
