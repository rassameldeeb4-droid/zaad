@extends('layouts.app')

@section('title', 'لوحة المستخدم - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">مرحباً، {{ auth()->user()->name }}</h4>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-card stat-primary">
                        <i class="bi bi-file-text fs-2"></i>
                        <h3>{{ $stats['total_orders'] }}</h3>
                        <small>إجمالي الطلبات</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-success">
                        <i class="bi bi-check-circle fs-2"></i>
                        <h3>{{ $stats['completed_orders'] }}</h3>
                        <small>الطلبات المكتملة</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card stat-warning">
                        <i class="bi bi-hourglass-split fs-2"></i>
                        <h3>{{ $stats['pending_orders'] }}</h3>
                        <small>الطلبات قيد التنفيذ</small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">آخر الطلبات</h5>
                <a href="{{ route('user.orders') }}" class="btn btn-outline-success btn-sm rounded-pill">عرض الكل</a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    @forelse($recentOrders as $order)
                        <div class="border-bottom p-3 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold">#{{ $order->id }}</span>
                                <span class="text-muted ms-2">{{ $order->services->pluck('name_ar')->implode('، ') ?: 'خدمة' }}</span>
                                <span class="badge bg-{{ $order->status->value === 'completed' ? 'success' : ($order->status->value === 'cancelled' ? 'danger' : 'warning') }} rounded-pill ms-2">
                                    {{ $order->status->value }}
                                </span>
                            </div>
                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <p class="text-muted mt-2">لا توجد طلبات بعد</p>
                            <a href="{{ route('user.orders.create') }}" class="btn btn-primary rounded-pill">إنشاء طلب جديد</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

