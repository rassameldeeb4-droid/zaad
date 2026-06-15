@extends('layouts.app')

@section('title', 'الخدمات - زاد')

@section('content')
    @include('components.header')

    <section class="py-5">
        <div class="container">
            <h1 class="section-title">خدماتنا</h1>
            <div class="row g-4">
                @forelse($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name_ar }}">
                            @elseif($service->icon)
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi {{ $service->icon }}" style="font-size: 4rem; color: #26C6C5;"></i>
                                </div>
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-heart-pulse" style="font-size: 4rem; color: #26C6C5;"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $service->name_ar }}</h5>
                                @if($service->name_en)
                                    <small class="text-muted mb-2">{{ $service->name_en }}</small>
                                @endif
                                <p class="card-text text-muted flex-grow-1">{{ $service->description_ar }}</p>
                                @auth
                                    <a href="{{ route('user.orders.create') }}" class="btn btn-primary rounded-pill">
                                        <i class="bi bi-plus-circle ms-1"></i> طلب الخدمة
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill">
                                        <i class="bi bi-plus-circle ms-1"></i> طلب الخدمة
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">لا توجد خدمات متاحة حالياً</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('components.footer')
@endsection

