@extends('layouts.app')

@section('title', 'الإشعارات - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row">
        <div class="col-lg-3 mb-4">
            @include('dashboard.user.sidebar')
        </div>
        <div class="col-lg-9">
            <h4 class="fw-bold mb-4">الإشعارات</h4>

            @php $notifications = auth()->user()->notifications()->latest()->paginate(20); @endphp

            @if(session('success'))
                <div class="alert alert-success rounded-3">{{ session('success') }}</div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">إجمالي {{ $notifications->total() }} إشعار</span>
                @if(auth()->user()->unreadNotifications->count() > 0)
                    <form action="{{ route('user.notifications.readAll') }}" method="POST" style="display:inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-check-all ms-1"></i>تحديد الكل كمقروء
                        </button>
                    </form>
                @endif
            </div>

            @if($notifications->count() === 0)
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bell" style="font-size:3rem"></i>
                    <p class="mt-2">لا توجد إشعارات</p>
                </div>
            @else
                <div class="list-group rounded-4 shadow-sm">
                    @foreach($notifications as $notification)
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-start p-3 {{ $notification->read_at ? '' : 'fw-bold' }}" style="{{ $notification->read_at ? '' : 'border-right:4px solid #26C6C5' }}">
                            <div>
                                <div>{{ $notification->data['title'] ?? 'إشعار' }}</div>
                                <small class="text-muted">{{ $notification->data['body'] ?? '' }}</small>
                                <br>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="d-flex gap-1">
                                @if(!$notification->read_at)
                                    <form action="{{ route('user.notifications.read', $notification->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success" title="تحديد كمقروء">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('user.notifications.delete', $notification->id) }}" method="POST" style="display:inline" onsubmit="return confirm('حذف الإشعار؟')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">{{ $notifications->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
