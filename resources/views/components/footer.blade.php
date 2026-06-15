<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5>
                    @php $logo = siteLogo(); @endphp
                    @if($logo)
                        <img src="{{ $logo }}" alt="زاد" style="max-height:35px;">
                    @else
                        <i class="bi bi-heart-pulse ms-2"></i>زاد للخدمات الطبية
                    @endif
                </h5>
                <p>منصة متخصصة في تقديم وتنسيق الخدمات الطبية المختلفة، تعمل كحلقة وصل بين المرضى ومقدمي الخدمات الطبية.</p>
            </div>
            <div class="col-lg-2">
                <h5>روابط سريعة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}">الرئيسية</a></li>
                    <li class="mb-2"><a href="{{ route('services') }}">الخدمات</a></li>

                </ul>
            </div>
            <div class="col-lg-3">
                <h5>خدماتنا</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">أشعة منزلية</a></li>
                    <li class="mb-2"><a href="#">تحاليل منزلية</a></li>
                    <li class="mb-2"><a href="#">تمريض منزلي</a></li>
                    <li class="mb-2"><a href="#">علاج طبيعي</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>تواصل معنا</h5>
                <ul class="list-unstyled">
                    @php
                        $cPhone = \App\Models\Setting::where('key', 'contact_phone')->value('value');
                        $cEmail = \App\Models\Setting::where('key', 'contact_email')->value('value');
                        $cAddress = \App\Models\Setting::where('key', 'contact_address')->value('value');
                    @endphp
                    @if($cPhone)
                        <li class="mb-2"><i class="bi bi-telephone ms-2"></i><a href="tel:{{ $cPhone }}" style="color:inherit;text-decoration:none;">{{ $cPhone }}</a></li>
                    @endif
                    @if($cEmail)
                        <li class="mb-2"><i class="bi bi-envelope ms-2"></i><a href="mailto:{{ $cEmail }}" style="color:inherit;text-decoration:none;">{{ $cEmail }}</a></li>
                    @endif
                    @if($cAddress)
                        <li class="mb-2"><i class="bi bi-geo-alt ms-2"></i>{{ $cAddress }}</li>
                    @endif
                    @if(!$cPhone && !$cEmail && !$cAddress)
                        <li class="mb-2 text-muted">لا توجد معلومات تواصل</li>
                    @endif
                </ul>
            </div>
        </div>
        <hr class="my-4" style="border-color: #334155;">
        <div class="text-center">
            <p class="mb-0">&copy; {{ date('Y') }} منصة زاد للخدمات الطبية. جميع الحقوق محفوظة.</p>
            <small class="text-muted mt-2 d-block">عدد الزيارات: {{ \App\Models\Setting::where('key', 'visits_total')->value('value') ?? 0 }}</small>
        </div>
    </div>
</footer>

