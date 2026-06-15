<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OtpApiService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct(?string $apiKey = null, ?string $baseUrl = null)
    {
        $this->apiKey = $apiKey ?? config('services.otp.api_key');
        $this->baseUrl = $baseUrl ?? config('services.otp.api_url');
    }

    public function sendOtp(string $phone): bool
    {
        if (empty($this->apiKey) || empty($this->baseUrl)) {
            return false;
        }

        try {
            $url = rtrim($this->baseUrl, '/') . '/api/send-otp.php';
            $response = Http::asJson()->post($url, [
                'api_key' => $this->apiKey,
                'to' => $phone,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    public function verifyOtp(string $phone, string $otp): bool
    {
        if (empty($this->apiKey) || empty($this->baseUrl)) {
            return false;
        }

        try {
            $url = rtrim($this->baseUrl, '/') . '/api/verify-otp.php';
            $response = Http::asJson()->post($url, [
                'api_key' => $this->apiKey,
                'to' => $phone,
                'otp' => $otp,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }
}
