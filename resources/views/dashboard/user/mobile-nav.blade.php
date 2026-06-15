<nav class="mobile-bottom-nav">
    <div class="d-flex">
        <a class="nav-item nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
            <i class="bi bi-house"></i>
            <span>الرئيسية</span>
        </a>
        <a class="nav-item nav-link {{ request()->routeIs('user.orders') ? 'active' : '' }}" href="{{ route('user.orders') }}">
            <i class="bi bi-file-text"></i>
            <span>طلباتي</span>
        </a>
        <a class="nav-item nav-link" data-bs-toggle="offcanvas" href="#moreMenu" role="button">
            <i class="bi bi-three-dots"></i>
            <span>المزيد</span>
        </a>
        <a class="nav-item nav-link" href="{{ route('user.orders.create') }}">
            <i class="bi bi-plus-circle"></i>
            <span>طلب جديد</span>
        </a>
        @php $unread = auth()->user()->unreadNotifications->count(); @endphp
        <a class="nav-item nav-link position-relative {{ request()->routeIs('user.notifications') ? 'active' : '' }}" href="{{ route('user.notifications') }}">
            <i class="bi bi-bell"></i>
            <span>الإشعارات</span>
            @if($unread > 0)
                <span class="badge bg-danger rounded-pill" style="position:absolute;top:0;right:55%;font-size:0.6rem;">{{ $unread > 99 ? '99+' : $unread }}</span>
            @endif
        </a>
        <a class="nav-item nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
            <i class="bi bi-person"></i>
            <span>حسابي</span>
        </a>
    </div>
</nav>

<div class="offcanvas offcanvas-bottom" tabindex="-1" id="moreMenu" style="height: auto; border-radius: 20px 20px 0 0;">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">القائمة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="row g-3">
            <div class="col-4 text-center">
                <a href="{{ route('user.dashboard') }}" class="text-decoration-none d-block py-3">
                    <i class="bi bi-house" style="font-size: 1.8rem; color: #26C6C5;"></i>
                    <small class="d-block mt-1 text-muted">الرئيسية</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <a href="{{ route('services') }}" class="text-decoration-none d-block py-3">
                    <i class="bi bi-grid" style="font-size: 1.8rem; color: #26C6C5;"></i>
                    <small class="d-block mt-1 text-muted">الخدمات</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <a href="{{ route('user.orders') }}" class="text-decoration-none d-block py-3">
                    <i class="bi bi-file-text" style="font-size: 1.8rem; color: #26C6C5;"></i>
                    <small class="d-block mt-1 text-muted">طلباتي</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <a href="#" class="text-decoration-none d-block py-3">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 1.8rem;"></i>
                    <small class="d-block mt-1 text-muted">طوارئ</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <a href="{{ route('user.notifications') }}" class="text-decoration-none d-block py-3 position-relative">
                    <i class="bi bi-bell" style="font-size: 1.8rem; color: #26C6C5;"></i>
                    @if($unread > 0)
                        <span class="badge bg-danger rounded-pill" style="position:absolute;top:0;right:50%;font-size:0.6rem;">{{ $unread > 99 ? '99+' : $unread }}</span>
                    @endif
                    <small class="d-block mt-1 text-muted">الإشعارات</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <a href="{{ route('user.profile') }}" class="text-decoration-none d-block py-3">
                    <i class="bi bi-person" style="font-size: 1.8rem; color: #26C6C5;"></i>
                    <small class="d-block mt-1 text-muted">حسابي</small>
                </a>
            </div>
            <div class="col-4 text-center">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-decoration-none d-block py-3 border-0 bg-transparent w-100">
                        <i class="bi bi-box-arrow-right" style="font-size: 1.8rem; color: #dc2626;"></i>
                        <small class="d-block mt-1 text-muted">خروج</small>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
