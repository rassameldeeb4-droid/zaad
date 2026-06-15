<?php

namespace App\Models;

use App\Enums\OrderPriority;
use App\Enums\OrderStatus;
use App\Notifications\OrderStatusNotification;
use App\Services\WhatsAppService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'patient_name',
        'patient_phone',
        'patient_age',
        'patient_gender',
        'address',
        'latitude',
        'longitude',
        'notes',
        'condition_description',
        'status',
        'priority',
        'assigned_employee_id',
        'scheduled_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'priority' => OrderPriority::class,
            'scheduled_at' => 'datetime',
            'completed_at' => 'datetime',
            'patient_age' => 'integer',
        ];
    }

    public function setPatientPhoneAttribute($value)
    {
        $this->attributes['patient_phone'] = normalizePhone($value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'order_service');
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(User::class, 'assigned_employee_id');
    }

    public function attachments()
    {
        return $this->hasMany(OrderAttachment::class);
    }

    public function logs()
    {
        return $this->hasMany(OrderLog::class);
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    protected static function booted(): void
    {
        static::updated(function (Order $order) {
            $recipients = collect();

            if ($order->isDirty('status')) {
                $old = $order->getOriginal('status');
                $new = $order->status;
                $title = 'تحديث حالة الطلب #' . $order->id;
                $body = 'تم تغيير حالة الطلب من "' . ($old?->label() ?? $old) . '" إلى "' . ($new?->label() ?? $new) . '"';
                $recipients = $recipients->merge(\App\Models\User::whereIn('role', ['admin', 'employee'])->get());
                if ($order->user) {
                    $recipients->push($order->user);
                }
                Notification::send($recipients->unique('id'), new OrderStatusNotification($order, $title, $body));

                $whatsapp = new WhatsAppService();
                if ($order->user) {
                    $whatsapp->sendOrderStatus($order->user->phone, $order->id, $new->label());
                }
            }

            if ($order->isDirty('assigned_employee_id') && $order->assigned_employee_id) {
                $employee = \App\Models\User::find($order->assigned_employee_id);
                if ($employee) {
                    $employee->notify(new OrderStatusNotification($order, 'تم تعيينك مسؤولاً عن الطلب #' . $order->id, 'تم تعيينك كموظف مسؤول عن الطلب رقم ' . $order->id));
                }
                if ($order->user) {
                    $empName = $employee?->name ?? 'موظف';
                    $order->user->notify(new OrderStatusNotification($order, 'تم تعيين موظف لطلبك #' . $order->id, 'تم تعيين ' . $empName . ' مسؤولاً عن طلبك رقم ' . $order->id));
                }
            }
        });
    }
}
