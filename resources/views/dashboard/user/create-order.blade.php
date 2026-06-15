@extends('layouts.app')

@section('title', 'طلب جديد - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">طلب جديد</h4>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <form action="{{ route('user.orders.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <h5 class="fw-bold mb-3"><i class="bi bi-person ms-2 text-success"></i>بيانات المريض</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الاسم <span class="text-danger">*</span></label>
                                <input type="text" name="patient_name" class="form-control @error('patient_name') is-invalid @enderror" value="{{ old('patient_name') }}" required>
                                @error('patient_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">رقم الهاتف <span class="text-danger">*</span></label>
                                <input type="text" name="patient_phone" class="form-control @error('patient_phone') is-invalid @enderror" value="{{ old('patient_phone') }}" required>
                                @error('patient_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">العمر</label>
                                <input type="number" name="patient_age" class="form-control @error('patient_age') is-invalid @enderror" value="{{ old('patient_age') }}">
                                @error('patient_age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">النوع</label>
                                <select name="patient_gender" class="form-select @error('patient_gender') is-invalid @enderror">
                                    <option value="">اختر</option>
                                    <option value="male" {{ old('patient_gender') == 'male' ? 'selected' : '' }}>ذكر</option>
                                    <option value="female" {{ old('patient_gender') == 'female' ? 'selected' : '' }}>أنثى</option>
                                </select>
                                @error('patient_gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">العنوان</label>
                                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address') }}">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">ملاحظات</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="2">{{ old('notes') }}</textarea>
                                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3"><i class="bi bi-file-text ms-2 text-success"></i>بيانات الطلب</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold">الخدمات المطلوبة <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    @foreach($services as $service)
                                        <div class="col-md-4 col-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="service_ids[]" value="{{ $service->id }}" id="service_{{ $service->id }}" {{ in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="service_{{ $service->id }}">
                                                    {{ $service->name_ar }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @error('service_ids') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                @error('service_ids.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الأولوية <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                    <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>عادي</option>
                                    <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>عاجل</option>
                                    <option value="emergency" {{ old('priority') == 'emergency' ? 'selected' : '' }}>طوارئ</option>
                                </select>
                                @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">وصف الحالة</label>
                                <textarea name="condition_description" class="form-control @error('condition_description') is-invalid @enderror" rows="3">{{ old('condition_description') }}</textarea>
                                @error('condition_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3"><i class="bi bi-paperclip ms-2 text-success"></i>ارفع صورة الفحص المطلوب (الروشتة)</h5>
                        <div class="mb-4">
                            <input type="file" id="prescription-input" class="form-control" accept=".jpg,.jpeg,.png">
                            <input type="hidden" name="prescription_data" id="prescription-data" value="">
                            <small class="text-muted">اختر صورة الروشتة</small>
                            <div id="prescription-preview" class="mt-2"></div>
                            @error('prescription_data') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt ms-2 text-success"></i>الموقع</h5>
                        <div class="mb-4">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">خط العرض</label>
                                    <input type="text" name="latitude" id="latitude" class="form-control" value="{{ old('latitude') }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">خط الطول</label>
                                    <input type="text" name="longitude" id="longitude" class="form-control" value="{{ old('longitude') }}" readonly>
                                </div>
                            </div>
                            <button type="button" id="get-location" class="btn btn-outline-success rounded-pill mt-2">
                                <i class="bi bi-crosshair"></i> احصل على موقعي الحالي
                            </button>
                            <div id="location-text" class="small mt-1 text-muted"></div>
                            @error('latitude') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            @error('longitude') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold">
                            <i class="bi bi-send ms-2"></i>إرسال الطلب
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var latInput = document.getElementById('latitude');
        var lngInput = document.getElementById('longitude');
        var locationText = document.getElementById('location-text');
        var btn = document.getElementById('get-location');

        btn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                locationText.textContent = 'المتصفح لا يدعم تحديد الموقع';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري التحديد...';

            navigator.geolocation.getCurrentPosition(
                function (pos) {
                    var lat = pos.coords.latitude.toFixed(6);
                    var lng = pos.coords.longitude.toFixed(6);
                    latInput.value = lat;
                    lngInput.value = lng;
                    locationText.textContent = 'الموقع: ' + lat + '، ' + lng;
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-crosshair"></i> احصل على موقعي الحالي';
                },
                function () {
                    locationText.textContent = 'فشل تحديد الموقع';
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-crosshair"></i> احصل على موقعي الحالي';
                }
            );
        });

        if (latInput.value && lngInput.value) {
            locationText.textContent = 'الموقع: ' + latInput.value + '، ' + lngInput.value;
        }

        var fileInput = document.getElementById('prescription-input');
        var hiddenData = document.getElementById('prescription-data');
        var preview = document.getElementById('prescription-preview');

        fileInput.addEventListener('change', function () {
            var file = fileInput.files[0];
            if (!file) return;

            var reader = new FileReader();
            reader.onload = function (e) {
                hiddenData.value = e.target.result;
                preview.innerHTML = '<img src="' + e.target.result + '" class="rounded-3" style="max-height:150px;border:1px solid #e2e8f0;">';
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush

