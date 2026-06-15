@extends('layouts.app')

@section('title', 'الملف الشخصي - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">الملف الشخصي</h4>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger rounded-3">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <form action="{{ route('user.profile') }}" method="POST">
                        @csrf
                        <h5 class="fw-bold mb-3"><i class="bi bi-person ms-2 text-success"></i>المعلومات الأساسية</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الاسم الكامل</label>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">رقم الهاتف</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->phone }}" disabled readonly>
                                <small class="text-muted">رقم الهاتف لا يمكن تعديله</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">العمر</label>
                                <input type="number" name="age" class="form-control" value="{{ auth()->user()->age }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">النوع</label>
                                <select name="gender" class="form-select">
                                    <option value="">اختر</option>
                                    <option value="male" {{ auth()->user()->gender == 'male' ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ auth()->user()->gender == 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">المحافظة</label>
                                <select name="governorate" class="form-select">
                                    <option value="">اختر المحافظة</option>
                                    @php $govs = ['القاهرة','الجيزة','الإسكندرية','الدقهلية','الشرقية','البحيرة','الغربية','القليوبية','المنوفية','كفر الشيخ','دمياط','بورسعيد','الإسماعيلية','السويس','المنيا','أسيوط','سوهاج','قنا','الأقصر','أسوان','مرسى مطروح','الوادي الجديد','شمال سيناء','جنوب سيناء','البحر الأحمر','الفيوم','بني سويف','الإسكندرية','مطروح','حلوان','السادس من أكتوبر']; @endphp
                                    @foreach($govs as $g)
                                        <option value="{{ $g }}" {{ auth()->user()->governorate == $g ? 'selected' : '' }}>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">العنوان التفصيلي</label>
                                <textarea name="address" class="form-control" rows="2">{{ auth()->user()->address }}</textarea>
                            </div>
                        </div>

                        <hr>
                        <h5 class="fw-bold mb-3"><i class="bi bi-lock ms-2 text-success"></i>تغيير كلمة المرور</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                                <input type="password" name="new_password" class="form-control" minlength="6">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">تأكيد كلمة المرور الجديدة</label>
                                <input type="password" name="new_password_confirmation" class="form-control" minlength="6">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-check-lg ms-1"></i>حفظ التغييرات
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
