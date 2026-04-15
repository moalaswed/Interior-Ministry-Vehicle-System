<?php

namespace App\Services;

use App\Filament\Resources\VehicleInsurances\VehicleInsuranceResource;
use App\Filament\Resources\VehicleLicenses\VehicleLicenseResource;
use App\Models\User;
use App\Models\VehicleInsurance;
use App\Models\VehicleLicense;
use Carbon\Carbon;
use Filament\Notifications\Notification;

class ComplianceExpiryNotifier
{
    /**
     * Notify user about expired licenses and insurances.
     *
     * @param User $user
     * @return void
     */
    public function notifyExpired(User $user): void
    {
        $now = Carbon::now()->startOfDay();

        // Check expired licenses
        $expiredLicensesCount = VehicleLicense::where('expires_at', '<', $now)
            ->where('status', '!=', 'CANCELLED')
            ->count();

        // Check expired insurances
        $expiredInsurancesCount = VehicleInsurance::where('expires_at', '<', $now)
            ->where('status', '!=', 'CANCELLED')
            ->count();

        // Notify about expired licenses
        if ($expiredLicensesCount > 0) {
            $this->sendLicenseNotification($user, $expiredLicensesCount);
        }

        // Notify about expired insurances
        if ($expiredInsurancesCount > 0) {
            $this->sendInsuranceNotification($user, $expiredInsurancesCount);
        }
    }

    /**
     * Send notification for expired licenses.
     *
     * @param User $user
     * @param int $count
     * @return void
     */
    protected function sendLicenseNotification(User $user, int $count): void
    {
        $licenseUrl = VehicleLicenseResource::getUrl('index', panel: 'admin');

        // Create and send notification to database
        Notification::make()
            ->title('Expired Vehicle Licenses')
            ->body("You have {$count} expired license(s). Click to review.")
            ->danger()
            ->persistent()
            ->actions([
                \Filament\Notifications\Actions\Action::make('open')
                    ->label('Open')
                    ->url($licenseUrl)
                    ->button(),
            ])
            ->sendToDatabase($user);

        // Store notification data in session for toast display
        session()->push('expiry_toast_notifications', [
            'title' => 'Expired Vehicle Licenses',
            'body' => "You have {$count} expired license(s). Click to review.",
            'url' => $licenseUrl,
        ]);
    }

    /**
     * Send notification for expired insurances.
     *
     * @param User $user
     * @param int $count
     * @return void
     */
    protected function sendInsuranceNotification(User $user, int $count): void
    {
        $insuranceUrl = VehicleInsuranceResource::getUrl('index', panel: 'admin');

        // Create and send notification to database
        Notification::make()
            ->title('Expired Vehicle Insurances')
            ->body("You have {$count} expired insurance(s). Click to review.")
            ->danger()
            ->persistent()
            ->actions([
                \Filament\Notifications\Actions\Action::make('open')
                    ->label('Open')
                    ->url($insuranceUrl)
                    ->button(),
            ])
            ->sendToDatabase($user);

        // Store notification data in session for toast display
        session()->push('expiry_toast_notifications', [
            'title' => 'Expired Vehicle Insurances',
            'body' => "You have {$count} expired insurance(s). Click to review.",
            'url' => $insuranceUrl,
        ]);
    }
}

