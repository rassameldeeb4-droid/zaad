<div class="dashboard-sidebar d-none d-lg-block">
    <div class="text-center mb-4">
        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 80px; height: 80px;">
            <i class="bi bi-person-badge text-white" style="font-size: 2.5rem;"></i>
        </div>
        <h6 class="fw-bold">{{ auth()->user()->name }}</h6>
        <small class="text-muted">{{ auth()->user()->role->value }}</small>
    </div>
    <hr>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}">
            <i class="bi bi-speedometer2 ms-2"></i>لوحة التحكم
        </a>
        <a class="nav-link {{ request()->routeIs('employee.orders') && !request()->routeIs('employee.orders.show') ? 'active' : '' }}" href="{{ route('employee.orders') }}">
            <i class="bi bi-file-text ms-2"></i>الطلبات
        </a>
        <hr>
        <a class="nav-link text-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right ms-2"></i>تسجيل خروج
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </nav>
</div>

