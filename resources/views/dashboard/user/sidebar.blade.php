<div class="dashboard-sidebar d-none d-lg-block">
    <div class="text-center mb-4">
        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px;">
            <i class="bi bi-person text-white" style="font-size: 2.5rem;"></i>
        </div>
        <h6 class="fw-bold">{{ auth()->user()->name }}</h6>
        <small class="text-muted">{{ auth()->user()->phone }}</small>
    </div>
    <hr>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
            <i class="bi bi-house ms-2"></i>الرئيسية
        </a>
        <a class="nav-link {{ request()->routeIs('user.orders.create') ? 'active' : '' }}" href="{{ route('user.orders.create') }}">
            <i class="bi bi-plus-circle ms-2"></i>طلب جديد
        </a>
        <a class="nav-link {{ request()->routeIs('user.orders') && !request()->routeIs('user.orders.show') ? 'active' : '' }}" href="{{ route('user.orders') }}">
            <i class="bi bi-file-text ms-2"></i>طلباتي
        </a>
        <a class="nav-link {{ request()->routeIs('user.notifications') ? 'active' : '' }}" href="{{ route('user.notifications') }}">
            <i class="bi bi-bell ms-2"></i>الإشعارات
        </a>
        <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
            <i class="bi bi-person ms-2"></i>الملف الشخصي
        </a>
        <hr>
        <a class="nav-link text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right ms-2"></i>تسجيل خروج
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </nav>
</div>

