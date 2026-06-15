<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\WhatsAppConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function edit()
    {
        $config = WhatsAppConfig::firstOrCreate(['id' => 1]);
        $logo = Setting::where('key', 'site_logo')->value('value');
        return view('admin.settings', compact('config', 'logo'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'api_key' => 'nullable|string',
            'api_url' => 'nullable|url',
            'phone_number_id' => 'nullable|string',
            'admin_phone' => 'nullable|string',
            'is_active' => 'boolean',
            'otp_api_key' => 'nullable|string',
            'otp_api_url' => 'nullable|url',
        ]);

        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        if (!empty($data['admin_phone'])) {
            $data['admin_phone'] = normalizePhone($data['admin_phone']);
        }

        $config = WhatsAppConfig::firstOrCreate(['id' => 1]);
        $config->update($data);

        return back()->with('success', 'تم حفظ الإعدادات بنجاح');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('logo')->store('settings', 'public');
        Setting::updateOrCreate(['key' => 'site_logo'], ['value' => $path]);

        return back()->with('success', 'تم رفع الشعار بنجاح');
    }

    public function removeLogo()
    {
        $path = Setting::where('key', 'site_logo')->value('value');
        if ($path) {
            Storage::disk('public')->delete($path);
            Setting::where('key', 'site_logo')->delete();
        }
        return back()->with('success', 'تم حذف الشعار');
    }
}
