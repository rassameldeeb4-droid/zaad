<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Rating;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $stats = [
            'total_orders' => Order::where('user_id', $user->id)->count(),
            'completed_orders' => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending_orders' => Order::where('user_id', $user->id)->whereIn('status', ['new', 'under_review', 'contacting', 'assigned', 'scheduled', 'in_progress'])->count(),
        ];
        $recentOrders = Order::where('user_id', $user->id)->with('services')->latest()->take(5)->get();
        return view('dashboard.user.index', compact('stats', 'recentOrders'));
    }

    public function notifications()
    {
        return view('dashboard.user.notifications');
    }

    public function markNotificationAsRead($id)
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return redirect()->back()->with('success', 'تم تحديد الإشعار كمقروء');
    }

    public function markAllNotificationsAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back()->with('success', 'تم تحديد الكل كمقروء');
    }

    public function destroyNotification($id)
    {
        auth()->user()->notifications()->find($id)?->delete();
        return redirect()->back()->with('success', 'تم حذف الإشعار');
    }

    public function profile()
    {
        return view('dashboard.user.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'nullable|integer|min:1|max:150',
            'gender' => 'nullable|in:male,female',
            'governorate' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('new_password')) {
            $validated['password'] = bcrypt($request->new_password);
        }

        unset($validated['new_password'], $validated['new_password_confirmation']);

        $user->update($validated);
        return redirect()->back()->with('success', 'تم تحديث الملف الشخصي بنجاح.');
    }

    public function showRate(Order $order)
    {
        if ($order->user_id !== auth()->id() || $order->rating) {
            abort(403);
        }
        return view('dashboard.user.rate', compact('order'));
    }

    public function storeRate(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id() || $order->rating) {
            abort(403);
        }

        $validated = $request->validate([
            'service_quality' => 'required|integer|min:1|max:5',
            'punctuality' => 'required|integer|min:1|max:5',
            'response_speed' => 'required|integer|min:1|max:5',
            'treatment' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $overall = ($validated['service_quality'] + $validated['punctuality'] + $validated['response_speed'] + $validated['treatment']) / 4;

        Rating::create([
            'order_id' => $order->id,
            'user_id' => auth()->id(),
            'service_quality' => $validated['service_quality'],
            'punctuality' => $validated['punctuality'],
            'response_speed' => $validated['response_speed'],
            'treatment' => $validated['treatment'],
            'overall' => $overall,
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()->route('user.orders.show', $order->id)->with('success', 'تم إرسال التقييم بنجاح. شكراً لك!');
    }
}
