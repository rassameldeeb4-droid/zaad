@extends('layouts.app')

@section('title', 'صورة الخدمة')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">{{ $service->name_ar }}</h5>
                        <p class="text-muted small">رفع صورة الخدمة</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success text-center">{{ session('success') }}</div>
                    @endif

                    @if ($service->image)
                        <div class="text-center mb-4">
                            <img src="{{ Storage::url($service->image) }}"
                                 alt="{{ $service->name_ar }}"
                                 class="rounded-3 shadow-sm"
                                 style="max-height:200px;width:auto">
                            <form method="POST" action="{{ route('admin.services.image.remove', $service) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('حذف الصورة؟')">
                                    <i class="bi bi-trash"></i> حذف الصورة
                                </button>
                            </form>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.services.image.upload', $service) }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اختر صورة</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn w-100 text-white fw-bold" style="background-color:#26C6C5">
                            <i class="bi bi-upload"></i> رفع الصورة
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('filament.admin.resources.services.edit', $service) }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-right"></i> العودة للخدمة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
