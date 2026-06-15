@extends('layouts.app')

@section('title', 'تفاصيل الطلب - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.employee.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">تفاصيل الطلب #{{ $order->id }}</h4>
                <a href="{{ route('employee.orders') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-arrow-right ms-1"></i>عودة
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle ms-2 text-success"></i>معلومات الطلب</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="text-muted">الخدمة:</td>
                                    <td class="fw-bold">{{ $order->services->pluck('name_ar')->implode('، ') ?: '—' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">الحالة:</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status->value === 'completed' ? 'success' : ($order->status->value === 'cancelled' ? 'danger' : 'warning') }} rounded-pill">
                                            {{ $order->status->value }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">الأولوية:</td>
                                    <td>
                                        @if($order->priority->value === 'emergency')
                                            <span class="badge bg-danger rounded-pill emergency-badge">طوارئ</span>
                                        @elseif($order->priority->value === 'urgent')
                                            <span class="badge bg-warning rounded-pill">عاجل</span>
                                        @else
                                            <span class="badge bg-secondary rounded-pill">عادي</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">تاريخ الإنشاء:</td>
                                    <td>{{ $order->created_at->format('Y/m/d h:i A') }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">المريض:</td>
                                    <td class="fw-bold">{{ $order->patient_name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">هاتف المريض:</td>
                                    <td>{{ $order->patient_phone }}</td>
                                </tr>
                                @if($order->address)
                                <tr>
                                    <td class="text-muted">العنوان:</td>
                                    <td>{{ $order->address }}</td>
                                </tr>
                                @endif
                                @if($order->latitude && $order->longitude)
                                <tr>
                                    <td class="text-muted">الموقع:</td>
                                    <td>
                                        <a href="https://www.google.com/maps?q={{ $order->latitude }},{{ $order->longitude }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill">
                                            <i class="bi bi-geo-alt"></i> عرض على الخريطة
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-gear ms-2 text-success"></i>تحديث الحالة</h5>
                            <form action="{{ route('employee.orders.status', $order->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <select name="status" class="form-select form-select-lg">
                                        <option value="under_review" {{ $order->status->value == 'under_review' ? 'selected' : '' }}>تحت المراجعة</option>
                                        <option value="contacting" {{ $order->status->value == 'contacting' ? 'selected' : '' }}>جاري التواصل</option>
                                        <option value="assigned" {{ $order->status->value == 'assigned' ? 'selected' : '' }}>تم الإسناد</option>
                                        <option value="scheduled" {{ $order->status->value == 'scheduled' ? 'selected' : '' }}>تم تحديد موعد</option>
                                        <option value="in_progress" {{ $order->status->value == 'in_progress' ? 'selected' : '' }}>جاري التنفيذ</option>
                                        <option value="completed" {{ $order->status->value == 'completed' ? 'selected' : '' }}>مكتمل</option>
                                        <option value="cancelled" {{ $order->status->value == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <textarea name="description" class="form-control" rows="2" placeholder="ملاحظات (اختياري)"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill">
                                    <i class="bi bi-check-lg ms-1"></i>تحديث الحالة
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                @if($order->attachments->count() > 0)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-paperclip ms-2 text-success"></i>المرفقات</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($order->attachments as $attachment)
                                    @if(in_array($attachment->file_type, ['image']))
                                        <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $attachment->file_path) }}" alt="{{ $attachment->file_name }}" class="rounded-3" style="max-height: 200px; max-width: 100%; object-fit: contain; border: 1px solid #e2e8f0;">
                                        </a>
                                    @else
                                        <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="btn btn-outline-secondary rounded-pill">
                                            <i class="bi bi-file-earmark ms-1"></i>{{ $attachment->file_name ?? 'ملف' }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-upload ms-2 text-success"></i>رفع تقرير</h5>
                            <form action="{{ route('employee.orders.report', $order->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <input type="file" name="report" class="form-control" required accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-primary w-100 rounded-pill">
                                            <i class="bi bi-upload ms-1"></i>رفع
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history ms-2 text-success"></i>سجل الطلب</h5>
                            <div class="order-timeline">
                                @forelse($order->logs as $log)
                                    <div class="timeline-item">
                                        <small class="text-muted">{{ $log->created_at->format('Y/m/d h:i A') }}</small>
                                        <p class="mb-0">{{ $log->description }}</p>
                                        <small class="text-muted">بواسطة: {{ $log->user->name ?? 'النظام' }}</small>
                                    </div>
                                @empty
                                    <p class="text-muted">لا توجد أحداث مسجلة</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.mobile-nav')
@endsection

