<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/services', [FrontController::class, 'services'])->name('services');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/management/login', [AuthController::class, 'showManagementLogin'])->name('management.login');
    Route::post('/management/login', [AuthController::class, 'managementLogin']);
});

Route::middleware('auth')->group(function () {
    Route::get('/otp/verify', [AuthController::class, 'showOtpForm'])->name('otp.verify.form');
    Route::post('/otp/verify', [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/otp/resend', [AuthController::class, 'resendOtp'])->name('otp.resend');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('phone.verified')->group(function () {
        Route::prefix('user')->name('user.')->middleware('role:patient')->group(function () {
            Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
            Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
            Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
            Route::get('/orders', [OrderController::class, 'myOrders'])->name('orders');
            Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
            Route::get('/orders/{order}/rate', [UserDashboardController::class, 'showRate'])->name('orders.rate');
            Route::post('/orders/{order}/rate', [UserDashboardController::class, 'storeRate']);
        });

        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/notifications', [UserDashboardController::class, 'notifications'])->name('notifications');
            Route::post('/notifications/{id}/read', [UserDashboardController::class, 'markNotificationAsRead'])->name('notifications.read');
            Route::post('/notifications/read-all', [UserDashboardController::class, 'markAllNotificationsAsRead'])->name('notifications.readAll');
            Route::delete('/notifications/{id}', [UserDashboardController::class, 'destroyNotification'])->name('notifications.delete');
            Route::get('/profile', [UserDashboardController::class, 'profile'])->name('profile');
            Route::post('/profile', [UserDashboardController::class, 'updateProfile']);
        });

        Route::get('/admin/settings', [SettingsController::class, 'edit'])->middleware('role:admin');
        Route::put('/admin/settings', [SettingsController::class, 'update'])->middleware('role:admin');
        Route::post('/admin/settings/logo', [SettingsController::class, 'uploadLogo'])->middleware('role:admin');
        Route::post('/admin/settings/logo/remove', [SettingsController::class, 'removeLogo'])->middleware('role:admin');

        Route::prefix('admin/services')->name('admin.services.image.')->middleware('role:admin')->group(function () {
            Route::get('/{service}/image', [\App\Http\Controllers\ServiceImageController::class, 'edit'])->name('edit');
            Route::post('/{service}/image', [\App\Http\Controllers\ServiceImageController::class, 'upload'])->name('upload');
            Route::delete('/{service}/image', [\App\Http\Controllers\ServiceImageController::class, 'destroy'])->name('remove');
        });

        Route::prefix('employee')->name('employee.')->middleware('role:employee,supervisor,admin')->group(function () {
            Route::get('/dashboard', [EmployeeController::class, 'index'])->name('dashboard');
            Route::get('/orders', [EmployeeController::class, 'orders'])->name('orders');
            Route::get('/orders/{order}', [EmployeeController::class, 'show'])->name('orders.show');
            Route::post('/orders/{order}/status', [EmployeeController::class, 'updateStatus'])->name('orders.status');
            Route::post('/orders/{order}/report', [EmployeeController::class, 'uploadReport'])->name('orders.report');
        });
    });
});

