<?php

use App\Providers\AppServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\Filament\AuthorPanelProvider;
use App\Providers\Filament\CordinateurPanelProvider;
use App\Providers\Filament\ReviewerPanelProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    AuthorPanelProvider::class,
    CordinateurPanelProvider::class,
    ReviewerPanelProvider::class,
];
