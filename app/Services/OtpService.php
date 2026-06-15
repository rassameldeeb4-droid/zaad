<?php

namespace App\Services;

use App\Models\Otp;
use Carbon\Carbon;

class OtpService
{
    public function generate(string $phone, string $type = 'verification'): Otp
    {
        Otp::where('phone', $phone)->where('is_used', false)->update(['is_used' => true]);

        $code = (string) random_int(100000, 999999);

        return Otp::create([
            'phone' => $phone,
            'code' => $code,
            'type' => $type,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);
    }

    public function verify(string $phone, string $code): bool
    {
        $otp = Otp::where('phone', $phone)
            ->where('code', $code)
            ->where('is_used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otp) {
            return false;
        }

        $otp->update(['is_used' => true]);

        return true;
    }
}
