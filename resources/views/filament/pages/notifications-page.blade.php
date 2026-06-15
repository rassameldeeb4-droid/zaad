<x-filament::page>
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <x-filament::button wire:click="markAllAsRead" color="gray">
                تحديد الكل كمقروء
            </x-filament::button>
        </div>

        @php $notifications = auth()->user()->notifications()->latest()->paginate(20); @endphp

        @if($notifications->count() === 0)
            <div class="text-center text-gray-500 py-8">
                <x-filament::icon name="heroicon-o-bell" class="w-12 h-12 mx-auto mb-2" />
                <p>لا توجد إشعارات</p>
            </div>
        @else
            <div class="space-y-2">
                @foreach($notifications as $notification)
                    <div class="bg-white rounded-lg shadow-sm p-4 flex justify-between items-start @if(!$notification->read_at) border-r-4 border-primary-500 @endif">
                        <div>
                            <p class="@if(!$notification->read_at) font-bold @endif">{{ $notification->data['title'] ?? 'إشعار' }}</p>
                            <p class="text-sm text-gray-500">{{ $notification->data['body'] ?? '' }}</p>
                            <p class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex gap-1">
                            @if(!$notification->read_at)
                                <x-filament::icon-button wire:click="markAsRead('{{ $notification->id }}')" icon="heroicon-o-check" color="success" tooltip="تحديد كمقروء" />
                            @endif
                            <x-filament::icon-button wire:click="deleteNotification('{{ $notification->id }}')" icon="heroicon-o-trash" color="danger" tooltip="حذف" />
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-filament::page>
