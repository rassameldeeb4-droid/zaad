@auth
    @if(auth()->user()->isManagement())
        @include('dashboard.employee.mobile-nav')
    @else
        @include('dashboard.user.mobile-nav')
    @endif
@endauth
