<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            @php $logo = siteLogo(); @endphp
            @if($logo)
                <img src="{{ $logo }}" alt="زاد" style="max-height:45px;">
            @else
                <i class="bi bi-heart-pulse" style="font-size: 2rem; color: var(--primary-color, #26C6C5);"></i>
                <span class="fw-bold fs-4" style="color: var(--primary-color, #26C6C5);">زاد</span>
                <small class="text-muted d-none d-sm-inline">للخدمات الطبية</small>
            @endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services') }}">الخدمات</a>
                </li>

            </ul>
            @auth
                <div class="d-flex align-items-center gap-3">
                    <div class="text-start">
                        <small class="d-block text-muted" style="font-size: 0.75rem;">{{ auth()->user()->role === 'admin' ? 'أدمن' : (auth()->user()->role === 'employee' ? 'موظف' : (auth()->user()->role === 'supervisor' ? 'مشرف' : 'مستخدم')) }}</small>
                        <span class="fw-bold" style="font-size: 0.9rem;">{{ auth()->user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                            <i class="bi bi-box-arrow-right ms-1"></i>تسجيل الخروج
                        </button>
                    </form>
                </div>
            @else
                <div class="d-flex gap-2">
                    <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-person-plus ms-1"></i>تسجيل جديد
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-primary rounded-pill">
                        <i class="bi bi-box-arrow-in-left ms-1"></i>دخول المستخدمين
                    </a>
                    <a href="{{ route('management.login') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-shield-lock ms-1"></i>دخول الإدارة
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

