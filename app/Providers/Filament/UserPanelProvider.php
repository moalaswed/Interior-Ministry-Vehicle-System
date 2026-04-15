<?php

namespace App\Providers\Filament;

use App\Http\Middleware\RedirectBasedOnRole;
use App\Http\Middleware\RequirePasswordChange;
use App\Http\Middleware\EnsureUserRoleForUserPanel;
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

class UserPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('user')
            ->path('user')
            ->brandName('نظام المركبات - المستخدم')
            ->login()
            ->authMiddleware([
                \Filament\Http\Middleware\Authenticate::class,
                EnsureUserRoleForUserPanel::class,
            ])
            ->collapsibleNavigationGroups(true)
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Slate,
                'danger' => '#ef4444',
                'success' => '#10b981',
                'warning' => '#f59e0b',
                'info' => '#3b82f6',
            ])
            ->font('Cairo', url: 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap')
            ->discoverResources(in: app_path('Filament/User/Resources'), for: 'App\Filament\User\Resources')
            ->resources([
                \App\Filament\Resources\VehicleStatusUpdates\VehicleStatusUpdateResource::class,
                \App\Filament\Resources\MovementRequests\MovementRequestResource::class,
                \App\Filament\Resources\Tamleeks\TamleekResource::class,
                \App\Filament\Resources\VehiclePurchases\VehiclePurchaseResource::class,
                \App\Filament\Resources\Vehicles\VehicleResource::class,
                \App\Filament\Resources\VehicleDecommissions\VehicleDecommissionResource::class,
                \App\Filament\Resources\VehicleInsurances\VehicleInsuranceResource::class,
                \App\Filament\Resources\VehicleLicenses\VehicleLicenseResource::class,
                \App\Filament\Resources\Drivers\DriverResource::class,
                \App\Filament\Resources\DriverAssignments\DriverAssignmentResource::class,
                \App\Filament\Resources\Accidents\AccidentResource::class,
                \App\Filament\Resources\MaintenanceSchedules\MaintenanceScheduleResource::class,
                \App\Filament\Resources\MaintenanceWorkOrders\MaintenanceWorkOrderResource::class,
                \App\Filament\Resources\SpareParts\SparePartResource::class,
                \App\Filament\Resources\Warehouses\WarehouseResource::class,
                \App\Filament\Resources\Agencies\AgencyResource::class,
                \App\Filament\Resources\Colors\ColorResource::class,
                \App\Filament\Resources\DesignTypes\DesignTypeResource::class,
                \App\Filament\Resources\InsuranceCompanies\InsuranceCompanyResource::class,
                \App\Filament\Resources\MaintenanceTypes\MaintenanceTypeResource::class,
                \App\Filament\Resources\ManufactureCountries\ManufactureCountryResource::class,
                \App\Filament\Resources\PurchaseSources\PurchaseSourceResource::class,
                \App\Filament\Resources\VehicleModels\VehicleModelResource::class,
                \App\Filament\Resources\VehicleTypes\VehicleTypeResource::class,
            ])
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\Filament\User\Pages')
            ->pages([
                \App\Filament\User\Pages\UserDashboard::class,
                \App\Filament\Pages\Auth\ChangePassword::class,
            ])
            ->discoverWidgets(in: app_path('Filament/User/Widgets'), for: 'App\Filament\User\Widgets')
            ->widgets([
                \App\Filament\Widgets\VehicleStatsOverview::class,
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
                RedirectBasedOnRole::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureUserRoleForUserPanel::class,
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
                    ->label('الرخص و التأمين')
                    ->icon('heroicon-o-clipboard-document-check'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('السائقين')
                    ->icon('heroicon-o-user-group'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('الصيانة')
                    ->icon('heroicon-o-wrench-screwdriver'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('دلائل')
                    ->icon('heroicon-o-folder'),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('التقارير')
                    ->icon('heroicon-o-document-chart-bar'),
            ]);
    }
}
