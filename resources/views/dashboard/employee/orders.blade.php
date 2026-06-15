@extends('layouts.app')

@section('title', 'الطلبات - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.employee.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">جميع الطلبات</h4>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>المريض</th>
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
                                        <td>{{ $order->patient_name }}</td>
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
                                        <td>{{ $order->created_at->format('Y/m/d h:i A') }}</td>
                                        <td>
                                            <a href="{{ route('employee.orders.show', $order->id) }}" class="btn btn-sm btn-primary rounded-pill">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">لا توجد طلبات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($orders->hasPages())
                <div class="mt-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>

@endsection

