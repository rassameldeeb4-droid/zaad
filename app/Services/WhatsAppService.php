<?php

namespace App\Services;

use App\Models\WhatsAppConfig;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    protected ?WhatsAppConfig $config;

    public function __construct()
    {
        $this->config = WhatsAppConfig::where('is_active', true)->first();
    }

    public function send(string $to, string $message): bool
    {
        if (!$this->config) {
            return false;
        }

        try {
            $response = Http::asJson()->post($this->config->api_url, [
                'api_key' => $this->config->api_key,
                'to' => $to,
                'message' => $message,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    public function sendOtp(string $phone, string $code): bool
    {
        $message = "مرحباً بك في زاد للخدمات الطبية\n";
        $message .= "رمز التحقق الخاص بك هو: {$code}\n";
        $message .= "يرجى استخدام هذا الرمز لإكمال عملية التحقق.\n";
        $message .= "هذا الرمز صالح لمدة 5 دقائق.";

        return $this->send($phone, $message);
    }

    public function sendOrderStatus(string $phone, string $orderNumber, string $status): bool
    {
        $message = "عزيزنا العميل، تم تحديث حالة طلبك رقم #{$orderNumber} إلى: {$status}\n";
        $message .= "لمتابعة طلبك: https://zaaad.store";
        return $this->send($phone, $message);
    }

    public function sendNewOrderNotification(string $patientPhone, string $orderNumber, string $patientName, array $services): bool
    {
        $servicesList = implode("\n", $services);
        $message = "مرحباً {$patientName}،\n";
        $message .= "تم استلام طلبك رقم #{$orderNumber} في زاد للخدمات الطبية.\n";
        $message .= "الخدمات المطلوبة:\n{$servicesList}\n";
        $message .= "لمتابعة طلبك: https://zaaad.store";
        return $this->send($patientPhone, $message);
    }

    public function sendAdminNotification(string $adminPhone, string $orderNumber, string $patientName, string $patientPhone): bool
    {
        $message = "طلب جديد في زاد للخدمات الطبية\n";
        $message .= "رقم الطلب: #{$orderNumber}\n";
        $message .= "المريض: {$patientName}\n";
        $message .= "هاتف المريض: {$patientPhone}\n";
        $message .= "https://zaaad.store";
        return $this->send($adminPhone, $message);
    }

    public function getAdminPhone(): ?string
    {
        return $this->config?->admin_phone;
    }
}
