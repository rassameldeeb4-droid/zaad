<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderAttachment;
use App\Models\OrderLog;
use App\Models\Service;
use App\Services\ActivityLogService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    protected ActivityLogService $activityLog;
    protected WhatsAppService $whatsAppService;

    public function __construct()
    {
        $this->activityLog = new ActivityLogService();
        $this->whatsAppService = new WhatsAppService();
    }

    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('dashboard.user.create-order', compact('services'));
    }

    public function store(Request $request)
    {
        $request->merge(['patient_phone' => normalizePhone($request->patient_phone)]);

        $validated = $request->validate([
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'patient_name' => 'required|string|max:255',
            'patient_phone' => 'required|string|max:20',
            'patient_age' => 'nullable|integer|min:1|max:150',
            'patient_gender' => 'nullable|in:male,female',
            'address' => 'nullable|string',
            'latitude' => 'nullable|string|max:50',
            'longitude' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
            'condition_description' => 'nullable|string',
            'priority' => 'required|in:normal,urgent,emergency',
            'prescription_data' => 'nullable|string',
        ]);

        $attachmentFiles = [];

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'new';

        $serviceIds = $validated['service_ids'];
        unset($validated['service_ids']);

        $order = Order::create($validated);
        $order->services()->attach($serviceIds);

        if (!empty($validated['prescription_data'])) {
            $data = $validated['prescription_data'];
            if (preg_match('/^data:image\/(\w+);base64,(.+)$/', $data, $m)) {
                $ext = $m[1] === 'jpeg' ? 'jpg' : $m[1];
                $bin = base64_decode($m[2]);
                $dir = 'orders/' . $order->id;
                $name = 'prescription_' . time() . '.' . $ext;
                $path = $dir . '/' . $name;
                Storage::disk('public')->put($path, $bin);
                OrderAttachment::create([
                    'order_id' => $order->id,
                    'file_path' => $path,
                    'file_name' => $name,
                    'file_type' => 'image',
                ]);
            }
        }

        OrderLog::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'action' => 'order_created',
            'description' => 'تم إنشاء الطلب',
        ]);

        $this->activityLog->log('order_created', 'Order', $order->id);

        $admins = \App\Models\User::whereIn('role', ['admin', 'employee'])->get();
        Notification::send($admins, new \App\Notifications\NewOrderNotification($order));

        $serviceNames = $order->services->pluck('name_ar')->toArray();
        $this->whatsAppService->sendNewOrderNotification(auth()->user()->phone, $order->id, auth()->user()->name, $serviceNames);
        $adminPhone = $this->whatsAppService->getAdminPhone();
        if ($adminPhone) {
            $this->whatsAppService->sendAdminNotification($adminPhone, $order->id, auth()->user()->name, auth()->user()->phone);
        }

        return redirect()->route('user.orders.show', $order->id)->with('success', 'تم إنشاء الطلب بنجاح.');
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['services', 'attachments'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('dashboard.user.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isManagement()) {
            abort(403);
        }

        $order->load(['services', 'attachments', 'logs.user', 'assignedEmployee', 'rating']);
        return view('dashboard.user.order-detail', compact('order'));
    }

    protected function getAttachmentType($file): string
    {
        $extension = $file->getClientOriginalExtension();

        return match ($extension) {
            'pdf' => 'pdf',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'image',
            'doc', 'docx' => 'pdf',
            default => 'image',
        };
    }
}
