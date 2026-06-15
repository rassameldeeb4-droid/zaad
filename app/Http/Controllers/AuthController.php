<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Otp;
use App\Services\OtpService;
use App\Services\OtpApiService;
use App\Services\WhatsAppService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    protected OtpService $otpService;
    protected WhatsAppService $whatsAppService;
    protected ActivityLogService $activityLog;

    public function __construct()
    {
        $this->otpService = new OtpService();
        $this->whatsAppService = new WhatsAppService();
        $this->activityLog = new ActivityLogService();
    }

    protected function sendOtpToUser(string $phone): ?string
    {
        $otpConfig = \App\Models\WhatsAppConfig::find(1);

        if ($otpConfig?->otp_api_key && $otpConfig?->otp_api_url) {
            $service = new OtpApiService($otpConfig->otp_api_key, $otpConfig->otp_api_url);
            return $service->sendOtp($phone) ? null : null;
        }

        $otp = $this->otpService->generate($phone);
        $sent = $this->whatsAppService->sendOtp($phone, $otp->code);

        if (!$sent && app()->environment('local')) {
            return $otp->code;
        }

        return null;
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge(['phone' => normalizePhone($request->phone)]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users',
            'age' => 'nullable|integer|min:1|max:150',
            'gender' => 'nullable|in:male,female',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'patient',
        ]);

        $code = $this->sendOtpToUser($user->phone);

        Auth::login($user);

        $this->activityLog->log('user_registered', 'User', $user->id, ['phone' => $user->phone]);

        $message = 'تم إنشاء الحساب بنجاح. يرجى إدخال رمز التحقق.';
        if ($code) {
            $message .= ' رمز التحقق للتجربة: ' . $code;
        }
        return redirect()->route('otp.verify.form')->with('success', $message);
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['phone' => normalizePhone($request->phone)]);

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['phone' => $validated['phone'], 'password' => $validated['password']])) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['phone' => 'تم تعطيل الحساب.']);
            }

            $this->activityLog->log('user_login', 'User', $user->id);

            if ($user->isManagement()) {
                return redirect('/admin');
            }

            return redirect()->route('user.dashboard');
        }

        return back()->withErrors(['phone' => 'بيانات الدخول غير صحيحة.']);
    }

    public function showManagementLogin()
    {
        return view('auth.management-login');
    }

    public function managementLogin(Request $request)
    {
        $request->merge(['phone' => normalizePhone($request->phone)]);

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['phone' => $validated['phone'], 'password' => $validated['password']])) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['phone' => 'تم تعطيل الحساب.']);
            }

            if (!$user->isManagement()) {
                Auth::logout();
                return back()->withErrors(['phone' => 'هذه الصفحة مخصصة للإدارة فقط.']);
            }

            $this->activityLog->log('management_login', 'User', $user->id);
            return redirect('/admin');
        }

        return back()->withErrors(['phone' => 'بيانات الدخول غير صحيحة.']);
    }

    public function showOtpForm()
    {
        return view('auth.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();

        $otpConfig = \App\Models\WhatsAppConfig::find(1);
        $verified = $otpConfig?->otp_api_key && $otpConfig?->otp_api_url
            ? (new OtpApiService($otpConfig->otp_api_key, $otpConfig->otp_api_url))->verifyOtp($user->phone, $validated['code'])
            : $this->otpService->verify($user->phone, $validated['code']);

        if ($verified) {
            $user->update(['phone_verified_at' => now()]);
            $this->activityLog->log('phone_verified', 'User', $user->id);

            if ($user->isManagement()) {
                return redirect('/admin')->with('success', 'تم التحقق من رقم الهاتف بنجاح.');
            }

            return redirect()->route('user.dashboard')->with('success', 'تم التحقق من رقم الهاتف بنجاح.');
        }

        return back()->withErrors(['code' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.']);
    }

    public function resendOtp()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $code = $this->sendOtpToUser($user->phone);

        $message = 'تم إعادة إرسال رمز التحقق.';
        if ($code) {
            $message .= ' رمز التحقق للتجربة: ' . $code;
        }
        return back()->with('success', $message);
    }

    public function logout(Request $request)
    {
        $this->activityLog->log('user_logout', 'User', auth()->id());
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
