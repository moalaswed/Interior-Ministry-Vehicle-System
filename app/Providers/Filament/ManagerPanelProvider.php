<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureManagerRoleForManagerPanel;
use App\Http\Middleware\RequirePasswordChange;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ManagerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('manager')
            ->path('manager')
            ->brandName('نظام إدارة المركبات - المدير')
            ->login()
            ->authMiddleware([
                \Filament\Http\Middleware\Authenticate::class,
                EnsureManagerRoleForManagerPanel::class,
            ])
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Slate,
                'danger' => '#ef4444',
                'success' => '#10b981',
                'warning' => '#f59e0b',
                'info' => '#3b82f6',
            ])
            ->font('Cairo', url: 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap')
            ->discoverResources(in: app_path('Filament/Manager/Resources'), for: 'App\Filament\Manager\Resources')
            ->discoverPages(in: app_path('Filament/Manager/Pages'), for: 'App\Filament\Manager\Pages')
            ->pages([
                \App\Filament\Manager\Pages\ManagerDashboard::class,
                \App\Filament\Pages\Auth\ChangePassword::class,
                \App\Filament\Pages\Reports\General\GeneralReportsIndex::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Manager/Widgets'), for: 'App\Filament\Manager\Widgets')
            ->widgets([
                \App\Filament\Manager\Widgets\ManagerVehicleStatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                \App\Http\Middleware\RedirectBasedOnRole::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureManagerRoleForManagerPanel::class,
                RequirePasswordChange::class,
            ])
            ->userMenuItems([
                'logout' => \Filament\Navigation\MenuItem::make()
                    ->label('تسجيل الخروج')
                    ->url('/logout')
                    ->icon('heroicon-o-arrow-right-on-rectangle'),
            ])
            ->navigationGroups([
                \Filament\Navigation\NavigationGroup::make()
                    ->label('المركبات')
                    ->icon('heroicon-o-truck'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('الإدارة')
                    ->icon('heroicon-o-cog-6-tooth'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('التقارير')
                    ->icon('heroicon-o-document-chart-bar'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('النظام'),
            ]);
    }
}
