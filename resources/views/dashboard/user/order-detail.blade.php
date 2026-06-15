@extends('layouts.app')

@section('title', 'تفاصيل الطلب - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">تفاصيل الطلب #{{ $order->id }}</h4>
                <a href="{{ route('user.orders') }}" class="btn btn-outline-secondary rounded-pill">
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
                                            <span class="badge bg-danger rounded-pill">طوارئ</span>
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
                                @if($order->assignedEmployee)
                                <tr>
                                    <td class="text-muted">الموظف المسؤول:</td>
                                    <td>{{ $order->assignedEmployee->name }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-person ms-2 text-success"></i>معلومات المريض</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="text-muted">الاسم:</td>
                                    <td class="fw-bold">{{ $order->patient_name }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">الهاتف:</td>
                                    <td>{{ $order->patient_phone }}</td>
                                </tr>
                                @if($order->patient_age)
                                <tr>
                                    <td class="text-muted">العمر:</td>
                                    <td>{{ $order->patient_age }}</td>
                                </tr>
                                @endif
                                @if($order->address)
                                <tr>
                                    <td class="text-muted">العنوان:</td>
                                    <td>{{ $order->address }}</td>
                                </tr>
                                @endif
                                @if($order->notes)
                                <tr>
                                    <td class="text-muted">ملاحظات:</td>
                                    <td>{{ $order->notes }}</td>
                                </tr>
                                @endif
                            </table>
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
                            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history ms-2 text-success"></i>سجل الطلب</h5>
                            <div class="order-timeline">
                                @forelse($order->logs as $log)
                                    <div class="timeline-item">
                                        <small class="text-muted">{{ $log->created_at->format('Y/m/d h:i A') }}</small>
                                        <p class="mb-0">{{ $log->description }}</p>
                                        @if($log->user)
                                            <small class="text-muted">بواسطة: {{ $log->user->name }}</small>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-muted">لا توجد أحداث مسجلة</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->status->value === 'completed' && !$order->rating)
                <div class="col-12 text-center">
                    <a href="{{ route('user.orders.rate', $order->id) }}" class="btn btn-primary btn-lg rounded-pill">
                        <i class="bi bi-star ms-2"></i>تقييم الخدمة
                    </a>
                </div>
                @endif

                @if($order->rating)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3"><i class="bi bi-star ms-2 text-warning"></i>تقييمك</h5>
                            <div class="d-flex align-items-center gap-4 flex-wrap">
                                <div>جودة الخدمة: <span class="fw-bold">{{ $order->rating->service_quality }}/5</span></div>
                                <div>الالتزام: <span class="fw-bold">{{ $order->rating->punctuality }}/5</span></div>
                                <div>سرعة الاستجابة: <span class="fw-bold">{{ $order->rating->response_speed }}/5</span></div>
                                <div>التعامل: <span class="fw-bold">{{ $order->rating->treatment }}/5</span></div>
                                <div class="fw-bold text-success">التقييم العام: {{ $order->rating->overall }}/5</div>
                            </div>
                            @if($order->rating->comment)
                                <p class="mt-2 text-muted">{{ $order->rating->comment }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

