<?php

namespace App\Providers;

use App\Http\Responses\RoleBasedLoginResponse;
use App\Http\Responses\UserLogoutResponse;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use App\Models\SparePartIssue;
use App\Models\Vehicle;
use App\Observers\SparePartIssueObserver;
use App\Observers\VehicleObserver;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;
use Illuminate\Support\facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use App\Listeners\LogUserLogin;
use App\Listeners\LogUserLogout;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LoginResponseContract::class, RoleBasedLoginResponse::class);

        // Bind logout response - check panel at resolution time
        $this->app->bind(LogoutResponse::class, function ($app) {
            try {
                $panel = \Filament\Facades\Filament::getCurrentPanel();
                if ($panel && $panel->getId() === 'user') {
                    return new UserLogoutResponse();
                }
            } catch (\Exception $e) {
                // If panel can't be determined, use default
            }
            return $app->make(\Filament\Http\Responses\Auth\LogoutResponse::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Schema::defaultStringLength(191);

        // تسجيل Observer لمزامنة المخزون تلقائياً
        SparePartIssue::observe(SparePartIssueObserver::class);

        // تسجيل Observer لإضافة المركبات المخردة تلقائياً
        Vehicle::observe(VehicleObserver::class);

        Event::listen(Login::class, LogUserLogin::class);
        Event::listen(Logout::class, LogUserLogout::class);
    }
}
