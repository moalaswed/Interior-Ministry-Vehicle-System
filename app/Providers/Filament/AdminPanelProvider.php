<?php

namespace App\Providers\Filament;

use App\Filament\Pages\CustomDashboard;
use App\Http\Middleware\EnsureSuperAdminForAdminPanel;
use App\Http\Middleware\RedirectBasedOnRole;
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
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('Interior Ministry Vehicle System')
            ->login()
            ->authMiddleware([
                \Filament\Http\Middleware\Authenticate::class,
                EnsureSuperAdminForAdminPanel::class,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->collapsibleNavigationGroups(true)
            ->navigationGroups([
                \Filament\Navigation\NavigationGroup::make()
                     ->label('النظام'),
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
                \Filament\Navigation\NavigationGroup::make()
                     ->label('المستخدمين')
                     ->icon('heroicon-o-users'),
            ])
            ->colors([
                'primary' => Color::Sky,
                'gray' => Color::Slate,
                'danger' => '#ef4444',
                'success' => '#10b981', 
                'warning' => '#f59e0b',
                'info' => '#3b82f6',
            ])
            ->font('Cairo', url: 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap')
            ->renderHook(
                'panels::body.end',
                fn () => view('filament.login-overlay')
            )
            ->renderHook(
                'panels::styles.before',
                fn () => '<style>
                    /* Logo styling - الوضع النهاري: أزرق داكن */
                    .fi-logo {
                        color: #1e3a5f !important;
                        font-size: 1.5rem !important;
                        font-weight: 700 !important;
                        font-family: "Cairo", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif !important;
                        letter-spacing: 0.5px !important;
                        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
                        line-height: 1.4 !important;
                        text-align: center !important;
                        white-space: normal !important;
                        max-width: 280px !important;
                    }
                    
                    /* الوضع الليلي: أبيض */
                    .dark .fi-logo {
                        color: white !important;
                        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5) !important;
                    }
                    
                    /* Header bar logo - display image next to brand name */
                    .fi-topbar .fi-logo,
                    .fi-header .fi-logo,
                    .fi-sidebar .fi-logo,
                    [data-slot="brand"] {
                        display: flex !important;
                        align-items: center !important;
                        gap: 0.75rem !important;
                        position: relative !important;
                    }
                    
                    /* Hide logo images in header - show text only */
                    .fi-topbar .fi-logo::before,
                    .fi-header .fi-logo::before,
                    .fi-sidebar .fi-logo::before,
                    [data-slot="brand"]::before,
                    .fi-topbar [data-slot="brand"] img,
                    .fi-header [data-slot="brand"] img,
                    .fi-sidebar [data-slot="brand"] img,
                    .fi-topbar .ministry-logo,
                    .fi-header .ministry-logo,
                    .fi-sidebar .ministry-logo {
                        display: none !important;
                        content: none !important;
                    }
                    
                    /* Ensure login page logo styling is separate */
                    .fi-simple-layout .fi-logo::before {
                        width: 120px !important;
                        height: 120px !important;
                    }
                    
                    /* Login page background */
                    .fi-simple-layout {
                        position: relative !important;
                        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%) !important;
                        min-height: 100vh !important;
                    }
                    
                    .fi-simple-main-ctn {
                        position: relative !important;
                        z-index: 1 !important;
                    }
                    
                    .fi-simple-main {
                        background: rgba(255, 255, 255, 0.98) !important;
                        border-radius: 16px !important;
                        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
                        backdrop-filter: blur(10px) !important;
                        border: 1px solid rgba(255, 255, 255, 0.2) !important;
                        padding: 3rem !important;
                        margin: 2rem auto !important;
                    }
                    
                    .dark .fi-simple-main {
                        background: rgba(30, 41, 59, 0.95) !important;
                        border: 1px solid rgba(148, 163, 184, 0.2) !important;
                    }
                    
                    /* Logo container on login page */
                    .fi-simple-layout .fi-logo {
                        color: #1e3a8a !important;
                        background: transparent !important;
                        padding: 0 !important;
                        padding-top: 130px !important;
                        border-radius: 0 !important;
                        box-shadow: none !important;
                        margin-bottom: 2rem !important;
                        text-shadow: none !important;
                        font-size: 1.75rem !important;
                        position: relative !important;
                        display: flex !important;
                        flex-direction: column !important;
                        align-items: center !important;
                    }
                    
                    /* Hide logo on login page - we use overlay instead */
                    .fi-simple-layout .fi-logo::before {
                        display: none !important;
                        content: none !important;
                    }
                    
                    /* Hide brand logo on login page */
                    .fi-simple-layout [data-slot="brand"],
                    .fi-simple-layout .fi-logo {
                        display: none !important;
                    }
                    
                    .dark .fi-simple-layout .fi-logo {
                        color: white !important;
                    }
                    
                    /* Additional styling for form elements */
                    .fi-simple-layout input {
                        border-radius: 8px !important;
                    }
                    
                    .fi-simple-layout button[type="submit"] {
                        border-radius: 8px !important;
                        font-weight: 600 !important;
                        padding: 0.75rem 1.5rem !important;
                    }
                    
                    /* Ministry Logo Pulse Animation */
                    @keyframes pulse {
                        0%, 100% {
                            transform: scale(1);
                            opacity: 1;
                        }
                        50% {
                            transform: scale(1.05);
                            opacity: 0.9;
                        }
                    }
                    
                    /* Logo container link */
                    .ministry-logo-link {
                        display: inline-block;
                        text-decoration: none;
                        transition: transform 0.2s ease;
                        cursor: pointer;
                    }
                    
                    .ministry-logo-link:hover {
                        transform: scale(1.02);
                    }
                    
                    /* Logo image with pulse animation */
                    .ministry-logo {
                        display: block;
                        max-width: 100%;
                        height: auto;
                        animation: pulse 2s ease-in-out infinite;
                        transition: animation-duration 0.3s ease;
                    }
                    
                    /* Increase pulse speed on hover */
                    .ministry-logo-link:hover .ministry-logo {
                        animation-duration: 1.2s;
                    }
                    
                    /* Ensure logo is properly sized in different contexts */
                    .fi-sidebar .ministry-logo,
                    .fi-topbar .ministry-logo,
                    .fi-header .ministry-logo,
                    [data-slot="brand"] .ministry-logo {
                        max-height: 40px;
                        width: auto;
                    }
                    
                    /* Login page logo sizing */
                    .fi-simple-layout .ministry-logo {
                        max-height: 120px;
                        width: auto;
                    }
                    
                    /* Center the logo in brand slot */
                    [data-slot="brand"] {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    }
                    
                    /* Hide FileUpload status indicators for cleaner design */
                    .filepond--file-status-main,
                    .filepond--file-status-sub,
                    .filepond--file-status-main:before,
                    .filepond--file-status-sub:before,
                    .filepond--file-status-main:after,
                    .filepond--file-status-sub:after {
                        display: none !important;
                    }
                    
                    /* Hide pending status text and cancel button */
                    .filepond--file-status-main[data-file-status-type="processing"] ~ .filepond--file-status-sub,
                    .filepond--file-status-main[data-file-status-type="processing"] {
                        display: none !important;
                    }
                    
                    /* Hide "Waiting for size" and "Pending" text */
                    .filepond--file-status-sub,
                    .filepond--file-status-main {
                        display: none !important;
                    }
                    
                    /* Hide spinner/loading icon */
                    .filepond--file-status-main svg,
                    .filepond--file-status-sub svg {
                        display: none !important;
                    }
                </style>'
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                CustomDashboard::class,
                \App\Filament\Pages\Auth\ChangePassword::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // Widgets are auto-discovered from app/Filament/Widgets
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
                EnsureSuperAdminForAdminPanel::class,
                RequirePasswordChange::class,
            ])
            ->globalSearchKeyBindings([])
            ->userMenuItems([
                'logout' => \Filament\Navigation\MenuItem::make()
                    ->label('تسجيل الخروج')
                    ->url('/logout')
                    ->icon('heroicon-o-arrow-right-on-rectangle'),
            ]);
    }
}
