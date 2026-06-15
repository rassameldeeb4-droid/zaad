<?php

if (!function_exists('siteLogo')) {
    function siteLogo(): ?string
    {
        $path = \App\Models\Setting::where('key', 'site_logo')->value('value');
        return $path ? asset('storage/' . $path) : null;
    }
}

if (!function_exists('normalizePhone')) {
    function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) return $phone;
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($phone) === 0) return $phone;
        if ($phone[0] !== '2') {
            $phone = '2' . $phone;
        }
        return $phone;
    }
}
