
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Notifications
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::button
                size="xs"
                color="gray"
                wire:click="markAllAsRead"
            >
                Mark all as read
            </x-filament::button>
        </x-slot>

        <div class="space-y-4">
            @forelse ($this->getNotifications() as $notification)

                <div class="flex items-start gap-3 p-3 rounded-xl
                    {{ $notification->read_at ? 'bg-gray-50 dark:bg-gray-900' : 'bg-primary-50 dark:bg-primary-950' }}">

                    <div class="mt-1">
                        @if (!$notification->read_at)
                            <span class="w-2 h-2 rounded-full bg-primary-500 block"></span>
                        @else
                            <x-filament::icon
                                icon="heroicon-o-check-circle"
                                class="w-5 h-5 text-gray-400"
                            />
                        @endif
                    </div>

                    <div class="flex-1">
                        <h4 class="font-semibold text-sm">
                            {{ $notification->data['title'] ?? 'Notification' }}
                        </h4>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $notification->data['body'] ?? '' }}
                        </p>

                        <span class="text-xs text-gray-400 mt-2 block">
                            {{ $notification->created_at->diffForHumans() }}
                        </span>
                    </div>

                    @if (!$notification->read_at)
                        <x-filament::button
                            size="xs"
                            color="gray"
                            outlined
                            wire:click="markAsRead('{{ $notification->id }}')"
                        >
                            Mark read
                        </x-filament::button>
                    @endif
                </div>

            @empty
                <div class="text-center py-8">
                    <x-filament::icon
                        icon="heroicon-o-bell"
                        class="w-10 h-10 mx-auto text-gray-400"
                    />

                    <p class="mt-3 text-sm text-gray-500">
                        No notifications yet.
                    </p>
                </div>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
