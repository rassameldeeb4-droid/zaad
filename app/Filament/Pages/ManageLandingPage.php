<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageLandingPage extends Page
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'إدارة الصفحة الرئيسية';

    protected static ?string $title = 'إدارة الصفحة الرئيسية';

    protected static ?string $slug = 'landing-page';

    protected string $view = 'filament.pages.manage-landing-page';

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'الإعدادات';
    }

    public array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'hero_title' => Setting::where('key', 'hero_title')->value('value') ?? 'زاد للخدمات الطبية',
            'hero_subtitle' => Setting::where('key', 'hero_subtitle')->value('value') ?? 'منصة متخصصة في تقديم وتنسيق الخدمات الطبية.',
            'hero_btn_text' => Setting::where('key', 'hero_btn_text')->value('value') ?? 'اطلب خدمة الآن',
            'hero_show_emergency' => (bool) (Setting::where('key', 'hero_show_emergency')->value('value') ?? true),
            'show_services_section' => (bool) (Setting::where('key', 'show_services_section')->value('value') ?? true),
            'show_footer' => (bool) (Setting::where('key', 'show_footer')->value('value') ?? true),
            'primary_color' => Setting::where('key', 'primary_color')->value('value') ?? '#26C6C5',
            'footer_text' => Setting::where('key', 'footer_text')->value('value') ?? 'جميع الحقوق محفوظة.',
            'contact_phone' => Setting::where('key', 'contact_phone')->value('value') ?? '',
            'contact_email' => Setting::where('key', 'contact_email')->value('value') ?? '',
            'contact_address' => Setting::where('key', 'contact_address')->value('value') ?? '',
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Placeholder::make('hero_section_sep')
                    ->label('قسم البطل (Hero)'),
                Forms\Components\TextInput::make('hero_title')
                    ->label('العنوان الرئيسي')
                    ->required(),
                Forms\Components\Textarea::make('hero_subtitle')
                    ->label('النص الفرعي')
                    ->rows(3),
                Forms\Components\TextInput::make('hero_btn_text')
                    ->label('نص زر الطلب'),
                Forms\Components\Toggle::make('hero_show_emergency')
                    ->label('إظهار زر الطوارئ'),
                Forms\Components\Placeholder::make('sections_sep')
                    ->label('الأقسام'),
                Forms\Components\Toggle::make('show_services_section')
                    ->label('إظهار قسم الخدمات'),
                Forms\Components\Toggle::make('show_footer')
                    ->label('إظهار الفوتر'),
                Forms\Components\Placeholder::make('colors_sep')
                    ->label('الألوان'),
                Forms\Components\ColorPicker::make('primary_color')
                    ->label('اللون الأساسي'),
                Forms\Components\Placeholder::make('footer_sep')
                    ->label('الفوتر'),
                Forms\Components\TextInput::make('footer_text')
                    ->label('نص الحقوق'),
                Forms\Components\Placeholder::make('contact_sep')
                    ->label('معلومات التواصل'),
                Forms\Components\TextInput::make('contact_phone')
                    ->label('رقم الهاتف')
                    ->placeholder('مثال: 201234567890'),
                Forms\Components\TextInput::make('contact_email')
                    ->label('البريد الإلكتروني')
                    ->email()
                    ->placeholder('مثال: info@zaaad.store'),
                Forms\Components\TextInput::make('contact_address')
                    ->label('العنوان')
                    ->placeholder('مثال: القاهرة، مصر'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        foreach ($this->data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => is_bool($value) ? ($value ? '1' : '0') : $value]
            );
        }

        Notification::make()
            ->title('تم حفظ الإعدادات')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTotalVisits(): int { return (int) (Setting::where('key', 'visits_total')->value('value') ?? 0); }
    public function getTodayVisits(): int { return (int) (Setting::where('key', 'visits_' . now()->format('Y-m-d'))->value('value') ?? 0); }
    public function getMonthlyVisits(): int { return (int) Setting::where('key', 'like', 'visits_' . now()->format('Y-m') . '%')->sum('value'); }
    public function getTotalServices(): int { return \App\Models\Service::count(); }
    public function getTotalUsers(): int { return \App\Models\User::where('role', 'patient')->count(); }
    public function getTotalEmployees(): int { return \App\Models\User::where('role', 'employee')->count(); }
    public function getTotalAdmins(): int { return \App\Models\User::where('role', 'admin')->count(); }
    public function getOnlineUsers(): int { return \App\Models\User::where('updated_at', '>=', now()->subMinutes(15))->count(); }
    public function getTotalOrders(): int { return \App\Models\Order::count(); }
    public function getPendingOrders(): int { return \App\Models\Order::where('status', 'pending')->count(); }
    public function getInProgressOrders(): int { return \App\Models\Order::whereIn('status', ['in_progress', 'assigned'])->count(); }
    public function getCompletedOrders(): int { return \App\Models\Order::where('status', 'completed')->count(); }
    public function getCancelledOrders(): int { return \App\Models\Order::where('status', 'cancelled')->count(); }
    public function getTopServices() { return \App\Models\Order::selectRaw('service_id, count(*) as total')->groupBy('service_id')->orderByDesc('total')->take(5)->get(); }
    public function getOrdersByMonth() { return \App\Models\Order::selectRaw("strftime('%Y-%m', created_at) as month, count(*) as total")->groupBy('month')->orderByDesc('month')->take(6)->get(); }
}
