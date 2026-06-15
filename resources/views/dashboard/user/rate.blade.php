@extends('layouts.app')

@section('title', 'تقييم الخدمة - زاد')

@section('content')
@include('components.header')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5 text-center">
                    <i class="bi bi-star text-warning" style="font-size: 4rem;"></i>
                    <h4 class="fw-bold mb-2">تقييم الخدمة</h4>
                    <p class="text-muted mb-4">نشكرك على استخدامك منصة زاد. يرجى تقييم الخدمة التي تلقيتها.</p>

                    <form action="{{ route('user.orders.rate', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold">جودة الخدمة</label>
                            <div class="rating-input">
                                <select name="service_quality" class="form-select form-select-lg text-center" required>
                                    <option value="5">ممتاز (5)</option>
                                    <option value="4">جيد جداً (4)</option>
                                    <option value="3">جيد (3)</option>
                                    <option value="2">مقبول (2)</option>
                                    <option value="1">ضعيف (1)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">الالتزام بالمواعيد</label>
                            <select name="punctuality" class="form-select form-select-lg text-center" required>
                                <option value="5">ممتاز (5)</option>
                                <option value="4">جيد جداً (4)</option>
                                <option value="3">جيد (3)</option>
                                <option value="2">مقبول (2)</option>
                                <option value="1">ضعيف (1)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">سرعة الاستجابة</label>
                            <select name="response_speed" class="form-select form-select-lg text-center" required>
                                <option value="5">ممتاز (5)</option>
                                <option value="4">جيد جداً (4)</option>
                                <option value="3">جيد (3)</option>
                                <option value="2">مقبول (2)</option>
                                <option value="1">ضعيف (1)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">التعامل</label>
                            <select name="treatment" class="form-select form-select-lg text-center" required>
                                <option value="5">ممتاز (5)</option>
                                <option value="4">جيد جداً (4)</option>
                                <option value="3">جيد (3)</option>
                                <option value="2">مقبول (2)</option>
                                <option value="1">ضعيف (1)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">تعليق إضافي (اختياري)</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="اكتب تعليقك هنا..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill fw-bold">
                            <i class="bi bi-send ms-2"></i>إرسال التقييم
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

