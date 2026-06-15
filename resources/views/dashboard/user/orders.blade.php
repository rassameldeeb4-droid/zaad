@extends('layouts.app')

@section('title', 'طلباتي - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">طلباتي</h4>
                <a href="{{ route('user.orders.create') }}" class="btn btn-primary rounded-pill">
                    <i class="bi bi-plus-circle ms-1"></i>طلب جديد
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>الخدمة</th>
                                    <th>الحالة</th>
                                    <th>الأولوية</th>
                                    <th>التاريخ</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td class="fw-bold">#{{ $order->id }}</td>
                                        <td>{{ $order->services->pluck('name_ar')->implode('، ') ?: '—' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->status->value === 'completed' ? 'success' : ($order->status->value === 'cancelled' ? 'danger' : 'warning') }} rounded-pill">
                                                {{ $order->status->value }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($order->priority->value === 'emergency')
                                                <span class="badge bg-danger rounded-pill emergency-badge">طوارئ</span>
                                            @elseif($order->priority->value === 'urgent')
                                                <span class="badge bg-warning rounded-pill">عاجل</span>
                                            @else
                                                <span class="badge bg-secondary rounded-pill">عادي</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                        <td>
                                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-outline-success rounded-pill">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            لا توجد طلبات
                                        </td>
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

