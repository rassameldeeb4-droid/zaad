<nav class="mobile-bottom-nav">
    <div class="d-flex">
        @if(auth()->user()->isAdmin())
            <a class="nav-item nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">
                <i class="bi bi-house"></i>
                <span>الرئيسية</span>
            </a>
            <a class="nav-item nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}" href="{{ url('/admin/orders') }}">
                <i class="bi bi-file-text"></i>
                <span>الطلبات</span>
            </a>
            <a class="nav-item nav-link {{ request()->is('admin/services*') ? 'active' : '' }}" href="{{ url('/admin/services') }}">
                <i class="bi bi-grid"></i>
                <span>الخدمات</span>
            </a>
            <a class="nav-item nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ url('/admin/users') }}">
                <i class="bi bi-people"></i>
                <span>المستخدمين</span>
            </a>
            <a class="nav-item nav-link" data-bs-toggle="offcanvas" href="#moreMenu" role="button">
                <i class="bi bi-three-dots"></i>
                <span>المزيد</span>
            </a>
        @else
            <a class="nav-item nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}">
                <i class="bi bi-house"></i>
                <span>الرئيسية</span>
            </a>
            <a class="nav-item nav-link {{ request()->routeIs('employee.orders*') ? 'active' : '' }}" href="{{ route('employee.orders') }}">
                <i class="bi bi-file-text"></i>
                <span>الطلبات</span>
            </a>
            <a class="nav-item nav-link {{ request()->is('user/notifications*') ? 'active' : '' }}" href="{{ url('/user/notifications') }}">
                <i class="bi bi-bell"></i>
                <span>الإشعارات</span>
            </a>
            <a class="nav-item nav-link" href="#">
                <i class="bi bi-exclamation-triangle text-danger"></i>
                <span>الطوارئ</span>
            </a>
            <a class="nav-item nav-link" data-bs-toggle="offcanvas" href="#moreMenu" role="button">
                <i class="bi bi-three-dots"></i>
                <span>المزيد</span>
            </a>
        @endif
    </div>
</nav>

<div class="offcanvas offcanvas-bottom" tabindex="-1" id="moreMenu" style="height: 80vh; border-radius: 20px 20px 0 0; overflow-y: auto;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">القائمة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @if(auth()->user()->isAdmin())
        <div class="mb-3">
            <h6 class="text-muted small fw-bold px-2">الإعدادات</h6>
            <div class="list-group rounded-3 border-0">
                <a href="{{ url('/admin/landing-page') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-house-gear" style="font-size:1.3rem;color:#26C6C5;width:24px"></i>
                    <span>إدارة الصفحة الرئيسية</span>
                </a>
                <a href="{{ url('/admin/notifications') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-bell" style="font-size:1.3rem;color:#f59e0b;width:24px"></i>
                    <span>الإشعارات</span>
                </a>
                <a href="{{ url('/admin/settings') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-gear" style="font-size:1.3rem;color:#6b7280;width:24px"></i>
                    <span>الإعدادات العامة</span>
                </a>
                <a href="{{ url('/admin/activity-logs') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-clock-history" style="font-size:1.3rem;color:#6366f1;width:24px"></i>
                    <span>سجل العمليات</span>
                </a>
            </div>
        </div>
        <div class="mb-3">
            <h6 class="text-muted small fw-bold px-2">أخرى</h6>
            <div class="list-group rounded-3 border-0">
                <a href="{{ url('/user/profile') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-person" style="font-size:1.3rem;color:#26C6C5;width:24px"></i>
                    <span>الملف الشخصي</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 w-100 text-start" style="color:#ef4444;">
                        <i class="bi bi-box-arrow-right" style="font-size:1.3rem;width:24px"></i>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="mb-3">
            <h6 class="text-muted small fw-bold px-2">أخرى</h6>
            <div class="list-group rounded-3 border-0">
                <a href="{{ url('/user/profile') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3">
                    <i class="bi bi-person" style="font-size:1.3rem;color:#26C6C5;width:24px"></i>
                    <span>الملف الشخصي</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 w-100 text-start" style="color:#ef4444;">
                        <i class="bi bi-box-arrow-right" style="font-size:1.3rem;width:24px"></i>
                        <span>تسجيل الخروج</span>
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
