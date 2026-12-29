<?php

namespace App\Filament\Author\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

class AuthorNotifications extends Widget
{
    protected string $view = 'filament.author.widgets.author-notifications';

    protected int|string|array $columnSpan = 'full';

    public function getNotifications(): Collection
    {
        return auth()->user()
            ->notifications()
            ->latest()
            ->limit(8)
            ->get();
    }

    public function markAsRead(string $id): void
    {
        auth()->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail()
            ->markAsRead();
    }

    public function markAllAsRead(): void
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);
    }
}