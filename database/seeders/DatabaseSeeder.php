<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Models\WhatsAppConfig;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'مدير النظام',
            'phone' => '0500000000',
            'email' => 'admin@zad.sa',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'phone_verified_at' => now(),
        ]);

        $employee = User::create([
            'name' => 'موظف زاد',
            'phone' => '0500000001',
            'email' => 'employee@zad.sa',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'is_active' => true,
            'phone_verified_at' => now(),
        ]);

        $services = [
            ['name_ar' => 'أشعة منزلية', 'description_ar' => 'خدمة الأشعة المنزلية في منزلك بأحدث الأجهزة', 'slug' => 'home-radiology', 'sort_order' => 1, 'icon' => 'bi-heart-pulse'],
            ['name_ar' => 'حجز مركز أشعة', 'description_ar' => 'حجز موعد في مراكز الأشعة المتعاقد معها', 'slug' => 'radiology-center', 'sort_order' => 2, 'icon' => 'bi-hospital'],
            ['name_ar' => 'تحاليل منزلية', 'description_ar' => 'خدمة سحب عينات التحاليل من المنزل', 'slug' => 'home-lab', 'sort_order' => 3, 'icon' => 'bi-droplet'],
            ['name_ar' => 'حجز معمل تحاليل', 'description_ar' => 'حجز موعد في معامل التحاليل', 'slug' => 'lab-booking', 'sort_order' => 4, 'icon' => 'bi-capsule'],
            ['name_ar' => 'تمريض منزلي', 'description_ar' => 'خدمات تمريضية منزلية على مدار الساعة', 'slug' => 'home-nursing', 'sort_order' => 5, 'icon' => 'bi-bandaid'],
            ['name_ar' => 'رعاية كبار السن', 'description_ar' => 'رعاية متكاملة لكبار السن في المنزل', 'slug' => 'elderly-care', 'sort_order' => 6, 'icon' => 'bi-person-wheelchair'],
            ['name_ar' => 'علاج طبيعي منزلي', 'description_ar' => 'جلسات علاج طبيعي في المنزل', 'slug' => 'home-physiotherapy', 'sort_order' => 7, 'icon' => 'bi-activity'],
            ['name_ar' => 'استشارات طبية', 'description_ar' => 'استشارات طبية عن بعد مع أطباء متخصصين', 'slug' => 'medical-consultation', 'sort_order' => 8, 'icon' => 'bi-stethoscope'],
            ['name_ar' => 'نقل المرضى', 'description_ar' => 'خدمة نقل المرضى بسيارات إسعاف مجهزة', 'slug' => 'patient-transport', 'sort_order' => 9, 'icon' => 'bi-shield-plus'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        WhatsAppConfig::create([
            'api_key' => '',
            'api_url' => '',
            'is_active' => false,
        ]);

        Setting::create(['key' => 'app_name', 'value' => 'زاد للخدمات الطبية']);
        Setting::create(['key' => 'contact_phone', 'value' => '']);
        Setting::create(['key' => 'contact_email', 'value' => '']);
        Setting::create(['key' => 'about_us', 'value' => '']);
    }
}
