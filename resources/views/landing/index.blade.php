@extends('layouts.app')

@section('title', $settings['hero_title'] ?? 'زاد للخدمات الطبية')

@php $primaryColor = $settings['primary_color'] ?? '#26C6C5'; @endphp

@push('styles')
<style>
    :root { --primary-color: {{ $primaryColor }}; }
    .navbar-brand i, .navbar-brand span { color: {{ $primaryColor }} !important; }
    .nav-link:hover { color: {{ $primaryColor }} !important; }
    .section-title::after { background: linear-gradient(135deg, {{ $primaryColor }}, {{ $primaryColor }}cc); }
    .btn-hero-primary { color: {{ $primaryColor }}; }
    .btn-hero-primary:hover { color: {{ $primaryColor }}; }
    .btn-hero-outline:hover { color: {{ $primaryColor }}; }
    .dashboard-sidebar .nav-link.active { background: linear-gradient(135deg, {{ $primaryColor }}, {{ $primaryColor }}cc); }
    .timeline-item::before { background: {{ $primaryColor }}; }
    .mobile-bottom-nav .nav-link.active,
    .mobile-bottom-nav .nav-link.active i,
    .mobile-bottom-nav .nav-link:hover { color: {{ $primaryColor }}; }
    .stat-card-primary { background: linear-gradient(135deg, {{ $primaryColor }}, {{ $primaryColor }}99); }
    .stat-card-success { background: linear-gradient(135deg, {{ $primaryColor }}, {{ $primaryColor }}77); }
</style>
@endpush

@section('content')
    @include('components.header')

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="mb-4">{{ $settings['hero_title'] ?? 'زاد للخدمات الطبية' }}</h1>
                    <p class="mb-4">{{ $settings['hero_subtitle'] ?? 'منصة متخصصة في تقديم وتنسيق الخدمات الطبية المختلفة، تساعد المرضى في الوصول إلى الخدمة المناسبة بأسرع وقت وبأعلى جودة.' }}</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-hero btn-hero-primary">
                            <i class="bi bi-plus-circle ms-2"></i>{{ $settings['hero_btn_text'] ?? 'اطلب خدمة الآن' }}
                        </a>
                        @if(!empty($settings['hero_show_emergency']) && $settings['hero_show_emergency'] === '1')
                        <a href="#" class="btn btn-hero btn-hero-outline">
                            <i class="bi bi-exclamation-triangle ms-2"></i>طلب طوارئ
                        </a>
                        @endif
                        <a href="#services" class="btn btn-hero btn-hero-outline">
                            <i class="bi bi-arrow-down ms-2"></i>اعرف المزيد
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <i class="bi bi-heart-pulse" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    @if(empty($settings['show_services_section']) || $settings['show_services_section'] === '1')
    <section id="services" class="py-5" style="background: white;">
        <div class="container">
            <h2 class="section-title">خدماتنا</h2>
            <div class="row g-4">
                @forelse($services as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="card service-card h-100">
                            @if($service->image)
                                <div style="aspect-ratio:1;overflow:hidden">
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name_ar }}" style="width:100%;height:100%;object-fit:cover;">
                                </div>
                            @elseif($service->icon)
                                <div class="bg-light d-flex align-items-center justify-content-center" style="aspect-ratio:1;">
                                    <i class="bi {{ $service->icon }}" style="font-size: 4rem; color: {{ $settings['primary_color'] ?? '#26C6C5' }};"></i>
                                </div>
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="aspect-ratio:1;">
                                    <i class="bi bi-heart-pulse" style="font-size: 4rem; color: {{ $settings['primary_color'] ?? '#26C6C5' }};"></i>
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
    @endif

    @if(empty($settings['show_footer']) || $settings['show_footer'] === '1')
        @include('components.footer')
    @endif
@endsection
