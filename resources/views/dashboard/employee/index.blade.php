@extends('layouts.app')

@section('title', 'لوحة الموظف - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.employee.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">لوحة التحكم</h4>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card stat-primary">
                        <i class="bi bi-file-text fs-2"></i>
                        <h3>{{ $stats['new_orders'] }}</h3>
                        <small>طلبات جديدة</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-success">
                        <i class="bi bi-gear fs-2"></i>
                        <h3>{{ $stats['in_progress'] }}</h3>
                        <small>قيد التنفيذ</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-danger">
                        <i class="bi bi-exclamation-triangle fs-2"></i>
                        <h3>{{ $stats['emergency'] }}</h3>
                        <small>طلبات طوارئ</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card stat-warning">
                        <i class="bi bi-check-circle fs-2"></i>
                        <h3>{{ $stats['completed_today'] }}</h3>
                        <small>مكتمل اليوم</small>
                    </div>
                </div>
            </div>

            @if($emergencyOrders->count() > 0)
            <div class="alert alert-danger rounded-4 mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle fs-3 ms-3"></i>
                    <div>
                        <strong>طلبات طوارئ!</strong> يوجد {{ $emergencyOrders->count() }} طلب طوارئ بحاجة إلى استجابة فورية.
                    </div>
                </div>
            </div>
            @endif

            <h5 class="fw-bold mb-3">الطلبات الجديدة</h5>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>المريض</th>
                                    <th>الخدمة</th>
                                    <th>الأولوية</th>
                                    <th>التاريخ</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newOrders as $order)
                                    <tr>
                                        <td class="fw-bold">#{{ $order->id }}</td>
                                        <td>{{ $order->patient_name }}</td>
                                        <td>{{ $order->services->pluck('name_ar')->implode('، ') ?: '—' }}</td>
                                        <td>
                                            @if($order->priority->value === 'emergency')
                                                <span class="badge bg-danger rounded-pill emergency-badge">طوارئ</span>
                                            @elseif($order->priority->value === 'urgent')
                                                <span class="badge bg-warning rounded-pill">عاجل</span>
                                            @else
                                                <span class="badge bg-secondary rounded-pill">عادي</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('Y/m/d h:i A') }}</td>
                                        <td>
                                            <a href="{{ route('employee.orders.show', $order->id) }}" class="btn btn-sm btn-primary rounded-pill">
                                                <i class="bi bi-eye"></i> عرض
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">لا توجد طلبات جديدة</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

