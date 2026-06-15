<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;

class NotificationsPage extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'الإشعارات';

    protected static ?string $title = 'الإشعارات';

    protected static ?string $slug = 'notifications';

    public static function getNavigationGroup(): string | \UnitEnum | null
    {
        return 'الإعدادات';
    }

    public function markAsRead($id): void
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
    }

    public function markAllAsRead(): void
    {
        auth()->user()->unreadNotifications->markAsRead();
        Notification::make()->title('تم تحديد الكل كمقروء')->success()->send();
    }

    public function deleteNotification($id): void
    {
        auth()->user()->notifications()->find($id)?->delete();
    }

    public function getView(): string
    {
        return 'filament.pages.notifications-page';
    }
}
