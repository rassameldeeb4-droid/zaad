<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderAttachment;
use App\Models\OrderLog;
use App\Services\ActivityLogService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    protected ActivityLogService $activityLog;
    protected WhatsAppService $whatsAppService;

    public function __construct()
    {
        $this->activityLog = new ActivityLogService();
        $this->whatsAppService = new WhatsAppService();
    }

    public function index()
    {
        $stats = [
            'new_orders' => Order::where('status', 'new')->count(),
            'in_progress' => Order::whereIn('status', ['under_review', 'contacting', 'assigned', 'scheduled', 'in_progress'])->count(),
            'emergency' => Order::where('priority', 'emergency')->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'completed_today' => Order::where('status', 'completed')->whereDate('completed_at', today())->count(),
        ];

        $newOrders = Order::where('status', 'new')->with('services', 'user')->latest()->take(10)->get();
        $emergencyOrders = Order::where('priority', 'emergency')->whereNotIn('status', ['completed', 'cancelled'])->with('services', 'user')->latest()->get();

        return view('dashboard.employee.index', compact('stats', 'newOrders', 'emergencyOrders'));
    }

    public function orders()
    {
        $orders = Order::with('services', 'user')->orderByRaw("FIELD(priority, 'emergency', 'urgent', 'normal')")->latest()->paginate(20);
        return view('dashboard.employee.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['services', 'attachments', 'logs.user', 'user', 'assignedEmployee']);
        return view('dashboard.employee.order-detail', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,under_review,contacting,assigned,scheduled,in_progress,report_uploaded,completed,cancelled',
            'description' => 'nullable|string|max:500',
        ]);

        $order->update([
            'status' => $validated['status'],
            'assigned_employee_id' => $order->assigned_employee_id ?? auth()->id(),
            'completed_at' => $validated['status'] === 'completed' ? now() : $order->completed_at,
        ]);

        OrderLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'status_updated_to_' . $validated['status'],
            'description' => $validated['description'] ?? "تم تحديث الحالة إلى: " . $validated['status'],
        ]);

        $this->activityLog->log('order_status_updated', 'Order', $order->id, ['status' => $validated['status']]);

        return redirect()->back()->with('success', 'تم تحديث حالة الطلب.');
    }

    public function uploadReport(Request $request, Order $order)
    {
        $validated = $request->validate([
            'report' => 'required|file|max:20480|mimes:jpg,jpeg,png,pdf,doc,docx',
        ]);

        $path = $request->file('report')->store('orders/' . $order->id . '/reports', 'public');

        OrderAttachment::create([
            'order_id' => $order->id,
            'file_path' => $path,
            'file_name' => $request->file('report')->getClientOriginalName(),
            'file_type' => 'pdf',
        ]);

        $order->update(['status' => 'report_uploaded']);

        OrderLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'report_uploaded',
            'description' => 'تم رفع التقرير الطبي',
        ]);

        $this->activityLog->log('report_uploaded', 'Order', $order->id);

        return redirect()->back()->with('success', 'تم رفع التقرير بنجاح.');
    }
}
