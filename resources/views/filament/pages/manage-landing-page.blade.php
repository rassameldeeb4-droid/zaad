<x-filament::page>
    @php
        $totalVisits = $this->getTotalVisits();
        $todayVisits = $this->getTodayVisits();
        $monthlyVisits = $this->getMonthlyVisits();
        $totalServices = $this->getTotalServices();
        $totalUsers = $this->getTotalUsers();
        $totalEmployees = $this->getTotalEmployees();
        $totalAdmins = $this->getTotalAdmins();
        $onlineUsers = $this->getOnlineUsers();
        $totalOrders = $this->getTotalOrders();
        $pendingOrders = $this->getPendingOrders();
        $inProgressOrders = $this->getInProgressOrders();
        $completedOrders = $this->getCompletedOrders();
        $cancelledOrders = $this->getCancelledOrders();
        $topServices = $this->getTopServices();
        $ordersByMonth = $this->getOrdersByMonth();
        $maxVal = $ordersByMonth->isNotEmpty() ? $ordersByMonth->max('total') : 0;
    @endphp

    <div style="margin-bottom:1.5rem">
        <h4 style="font-weight:700;margin-bottom:1rem;font-size:1rem">الزيارات</h4>
        <div style="display:flex;flex-wrap:wrap;gap:0.75rem">
            @foreach ([
                ['label' => 'إجمالي الزيارات', 'value' => $totalVisits, 'icon' => 'bi-eye', 'color' => '#6366f1'],
                ['label' => 'زيارات اليوم', 'value' => $todayVisits, 'icon' => 'bi-calendar-day', 'color' => '#f59e0b'],
                ['label' => 'زيارات هذا الشهر', 'value' => $monthlyVisits, 'icon' => 'bi-calendar-month', 'color' => '#ec4899'],
            ] as $card)
            <div style="background:{{ $card['color'] }};color:#fff;border-radius:1rem;padding:1.25rem;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:150px;flex:1">
                <div style="font-size:2rem;margin-bottom:0.25rem"><i class="{{ $card['icon'] }}"></i></div>
                <div style="font-size:1.5rem;font-weight:700">{{ $card['value'] }}</div>
                <div style="font-size:0.8rem;opacity:0.9">{{ $card['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div style="margin-bottom:1.5rem">
        <h4 style="font-weight:700;margin-bottom:1rem;font-size:1rem">المستخدمين</h4>
        <div style="display:flex;flex-wrap:wrap;gap:0.75rem">
            @foreach ([
                ['label' => 'العملاء', 'value' => $totalUsers, 'icon' => 'bi-people', 'color' => '#26C6C5'],
                ['label' => 'الموظفين', 'value' => $totalEmployees, 'icon' => 'bi-person-workspace', 'color' => '#8b5cf6'],
                ['label' => 'المديرين', 'value' => $totalAdmins, 'icon' => 'bi-shield-lock', 'color' => '#ef4444'],
                ['label' => 'نشط حالياً', 'value' => $onlineUsers, 'icon' => 'bi-person-check', 'color' => '#22c55e'],
            ] as $card)
            <div style="background:{{ $card['color'] }};color:#fff;border-radius:1rem;padding:1.25rem;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:150px;flex:1">
                <div style="font-size:2rem;margin-bottom:0.25rem"><i class="{{ $card['icon'] }}"></i></div>
                <div style="font-size:1.5rem;font-weight:700">{{ $card['value'] }}</div>
                <div style="font-size:0.8rem;opacity:0.9">{{ $card['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <div style="margin-bottom:1.5rem">
        <h4 style="font-weight:700;margin-bottom:1rem;font-size:1rem">الخدمات والطلبات</h4>
        <div style="display:flex;flex-wrap:wrap;gap:0.75rem">
            @foreach ([
                ['label' => 'الخدمات', 'value' => $totalServices, 'icon' => 'bi-grid', 'color' => '#06b6d4'],
                ['label' => 'إجمالي الطلبات', 'value' => $totalOrders, 'icon' => 'bi-receipt', 'color' => '#6366f1'],
                ['label' => 'قيد الانتظار', 'value' => $pendingOrders, 'icon' => 'bi-clock', 'color' => '#f97316'],
                ['label' => 'قيد التنفيذ', 'value' => $inProgressOrders, 'icon' => 'bi-gear', 'color' => '#3b82f6'],
                ['label' => 'مكتملة', 'value' => $completedOrders, 'icon' => 'bi-check-circle', 'color' => '#22c55e'],
                ['label' => 'ملغية', 'value' => $cancelledOrders, 'icon' => 'bi-x-circle', 'color' => '#ef4444'],
            ] as $card)
            <div style="background:{{ $card['color'] }};color:#fff;border-radius:1rem;padding:1.25rem;text-align:center;box-shadow:0 4px 12px rgba(0,0,0,0.1);min-width:150px;flex:1">
                <div style="font-size:2rem;margin-bottom:0.25rem"><i class="{{ $card['icon'] }}"></i></div>
                <div style="font-size:1.5rem;font-weight:700">{{ $card['value'] }}</div>
                <div style="font-size:0.8rem;opacity:0.9">{{ $card['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    @if ($topServices->isNotEmpty())
    <div style="margin-bottom:1.5rem">
        <h4 style="font-weight:700;margin-bottom:1rem;font-size:1rem">أكثر الخدمات طلباً</h4>
        <table style="width:100%;border-collapse:collapse;font-size:0.9rem">
            <thead><tr>
                <th style="text-align:right;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">#</th>
                <th style="text-align:right;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">الخدمة</th>
                <th style="text-align:center;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">عدد الطلبات</th>
            </tr></thead>
            <tbody>
            @foreach ($topServices as $i => $item)
            <tr>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9;color:#94a3b8">{{ $i + 1 }}</td>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9;font-weight:500">{{ optional(\App\Models\Service::find($item->service_id))->name_ar ?? '—' }}</td>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#26C6C5">{{ $item->total }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if ($ordersByMonth->isNotEmpty())
    <div style="margin-bottom:0.5rem">
        <h4 style="font-weight:700;margin-bottom:1rem;font-size:1rem">الطلبات حسب الشهر</h4>
        <table style="width:100%;border-collapse:collapse;font-size:0.9rem">
            <thead><tr>
                <th style="text-align:right;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">الشهر</th>
                <th style="text-align:center;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">عدد الطلبات</th>
                <th style="text-align:center;padding:0.5rem 0.75rem;border-bottom:2px solid #e2e8f0;color:#64748b">الشريط</th>
            </tr></thead>
            <tbody>
            @foreach ($ordersByMonth as $item)
            @php $pct = $maxVal > 0 ? ($item->total / $maxVal * 100) : 0; @endphp
            <tr>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9;font-weight:500">{{ $item->month }}</td>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9;text-align:center;font-weight:700;color:#26C6C5">{{ $item->total }}</td>
                <td style="padding:0.5rem 0.75rem;border-bottom:1px solid #f1f5f9"><div style="height:8px;background:#E0F7FA;border-radius:4px;overflow:hidden"><div style="height:100%;width:{{ round($pct) }}%;background:#26C6C5;border-radius:4px"></div></div></td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{ $this->form }}

    <div style="margin-top: 1rem; text-align: center; padding-bottom: 2rem;">
        <button type="submit" wire:click="save"
                style="background-color:#26C6C5;color:#fff;border:none;border-radius:2rem;padding:0.75rem 2rem;font-size:1rem;font-weight:700;cursor:pointer">
            حفظ الإعدادات
        </button>
    </div>
</x-filament::page>
