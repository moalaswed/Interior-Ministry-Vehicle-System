<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Drivers\DriverResource;
use App\Filament\Resources\MaintenanceWorkOrders\MaintenanceWorkOrderResource;
use App\Filament\Resources\MovementRequests\MovementRequestResource;
use App\Filament\Resources\SpareParts\SparePartResource;
use App\Filament\Resources\VehicleInsurances\VehicleInsuranceResource;
use App\Filament\Resources\VehicleLicenses\VehicleLicenseResource;
use App\Filament\Resources\Vehicles\VehicleResource;
use App\Models\Driver;
use App\Models\SparePart;
use App\Models\VehicleInsurance;
use App\Models\VehicleLicense;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VehicleStatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $totalVehicles = \App\Models\Vehicle::count();
        
        // Count vehicles with maintenance work orders in IN_PROGRESS status
        $underMaintenance = \App\Models\MaintenanceWorkOrder::where('status', 'IN_PROGRESS')
            ->pluck('vehicle_id')
            ->unique()
            ->count();
        
        $decommissioned = \App\Models\Vehicle::where('current_status', 'decommissioned')->count();
        
        // Count active assignments/dispatches from movement_requests table
        // Active means: APPROVED or IN_PROGRESS status AND (expected_return_at is in future OR NULL)
        $now = Carbon::now();
        $assignedVehicles = \App\Models\MovementRequest::whereIn('status', ['APPROVED', 'IN_PROGRESS'])
            ->where(function($query) use ($now) {
                $query->whereNull('expected_return_at')
                      ->orWhere('expected_return_at', '>', $now);
            })
            ->pluck('vehicle_id')
            ->unique()
            ->count();
        
        // Calculate available vehicles from database
        // Get vehicles with current_status = 'available' from vehicles table
        $availableVehicles = \App\Models\Vehicle::where('current_status', 'available')->count();
        
        // If no vehicles found with 'available' status, calculate from other statuses
        // Available = Total - Decommissioned - Under Maintenance - Assigned
        if ($availableVehicles == 0 && $totalVehicles > 0) {
            $availableVehicles = $totalVehicles - $decommissioned - $underMaintenance - $assignedVehicles;
            $availableVehicles = max(0, $availableVehicles);
        }
        $totalRequests = \App\Models\MovementRequest::count();
        $activeWorkOrders = \App\Models\MaintenanceWorkOrder::where('status', 'OPEN')->orWhere('status', 'IN_PROGRESS')->count();

        // Calculate Utilization Rate: Assigned / (Assigned + Available)
        $operationalFleet = $assignedVehicles + $availableVehicles;
        $utilizationRate = $operationalFleet > 0 ? round(($assignedVehicles / $operationalFleet) * 100, 1) : 0;

        // Check expired licenses - include those with EXPIRED status OR expires_at < today
        $todayDate = Carbon::today()->format('Y-m-d');
        $expiredLicensesCount = VehicleLicense::where(function($query) use ($todayDate) {
                $query->whereRaw('DATE(expires_at) < ?', [$todayDate])
                      ->orWhereIn('status', ['EXPIRED', 'expired']);
            })
            ->whereNotIn('status', ['CANCELLED', 'cancelled'])
            ->count();

        // Check expired insurances - include those with EXPIRED status OR expires_at < today
        $expiredInsurancesCount = VehicleInsurance::where(function($query) use ($todayDate) {
                $query->whereRaw('DATE(expires_at) < ?', [$todayDate])
                      ->orWhereIn('status', ['EXPIRED', 'expired']);
            })
            ->whereNotIn('status', ['CANCELLED', 'cancelled'])
            ->count();

        // Count spare parts
        $sparePartsCount = SparePart::count();

        // Count available drivers (active drivers)
        $availableDrivers = Driver::where('is_active', true)->count();

        // Get current panel ID to make URLs panel-aware
        $currentPanel = \Filament\Facades\Filament::getCurrentPanel()?->getId() ?? 'admin';

        // Helper function to safely get resource URL, returns null if resource doesn't exist in panel
        $getResourceUrl = function (string $resourceClass, string $panelId) {
            try {
                return $resourceClass::getUrl('index', panel: $panelId);
            } catch (\Symfony\Component\Routing\Exception\RouteNotFoundException $e) {
                // Resource doesn't exist in this panel
                return null;
            } catch (\Exception $e) {
                // Any other error
                return null;
            }
        };

        // Helper function to conditionally add URL to Stat
        $addUrlIfExists = function (Stat $stat, ?string $url) {
            return $url ? $stat->url($url) : $stat;
        };

        // Prepare URLs for all cards - use current panel, safely handle missing resources
        $vehicleUrl = $getResourceUrl(VehicleResource::class, $currentPanel);
        $movementRequestUrl = $getResourceUrl(MovementRequestResource::class, $currentPanel);
        $workOrderUrl = $getResourceUrl(MaintenanceWorkOrderResource::class, $currentPanel);
        $licenseUrl = $getResourceUrl(VehicleLicenseResource::class, $currentPanel);
        $insuranceUrl = $getResourceUrl(VehicleInsuranceResource::class, $currentPanel);
        $sparePartsUrl = $getResourceUrl(SparePartResource::class, $currentPanel);
        $driversUrl = $getResourceUrl(DriverResource::class, $currentPanel);

        return [
            $addUrlIfExists(
                Stat::make('إجمالي المركبات', $totalVehicles)
                    ->description('حجم الأسطول الكلي')
                    ->descriptionIcon('heroicon-m-truck')
                    ->chart([7, 4, 6, 8, 5, 9, 10])
                    ->color('info'),
                $vehicleUrl
            ),

            $addUrlIfExists(
                Stat::make('المركبات المتاحة', $availableVehicles)
                    ->description('جاهزة للاستخدام')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->chart([15, 10, 12, 10, 15, 20, 18])
                    ->color('success'),
                $vehicleUrl
            ),

            $addUrlIfExists(
                Stat::make('تحت الصيانة', $underMaintenance)
                    ->description('خارج الخدمة مؤقتاً')
                    ->descriptionIcon('heroicon-m-wrench-screwdriver')
                    ->chart([2, 5, 3, 4, 3, 5, 2])
                    ->color('danger'),
                $vehicleUrl
            ),

            $addUrlIfExists(
                Stat::make('مكلفة / مصروفة', $assignedVehicles)
                    ->description('في مهمة حالياً')
                    ->descriptionIcon('heroicon-m-user-group')
                    ->chart([10, 12, 15, 14, 18, 15, 17])
                    ->color('warning'),
                $movementRequestUrl
            ),

            $addUrlIfExists(
                Stat::make('المخردة', $decommissioned)
                    ->description('خرجت من الخدمة نهائياً')
                    ->descriptionIcon('heroicon-m-trash')
                    ->color('gray'),
                $vehicleUrl
            ),

            $addUrlIfExists(
                Stat::make('طلبات الحركة', $totalRequests)
                    ->description('إجمالي الطلبات المسجلة')
                    ->descriptionIcon('heroicon-m-document-text')
                    ->chart([20, 25, 30, 28, 35, 40, 45])
                    ->color('primary'),
                $movementRequestUrl
            ),

            $addUrlIfExists(
                Stat::make('أوامر صيانة نشطة', $activeWorkOrders)
                    ->description('تتطلب إجراءات')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->chart([1, 2, 1, 3, 2, 4, 3])
                    ->color('danger'),
                $workOrderUrl
            ),

            $addUrlIfExists(
                Stat::make('معدل الاستخدام', $utilizationRate . '%')
                    ->description('المركبات النشطة نسبة للمتاحة')
                    ->descriptionIcon('heroicon-m-chart-bar')
                    ->color('success'),
                $vehicleUrl
            ),

            $addUrlIfExists(
                Stat::make('الرخص المنتهية', $expiredLicensesCount)
                    ->description($expiredLicensesCount > 0 ? 'تتطلب تجديد فوري' : 'جميع الرخص سارية')
                    ->descriptionIcon($expiredLicensesCount > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                    ->chart($expiredLicensesCount > 0 ? [2, 3, 2, 4, 3, 5, 4] : [0, 0, 0, 0, 0, 0, 0])
                    ->color($expiredLicensesCount > 0 ? 'danger' : 'success'),
                $expiredLicensesCount > 0 ? $licenseUrl : null
            ),

            $addUrlIfExists(
                Stat::make('التأمينات المنتهية', $expiredInsurancesCount)
                    ->description($expiredInsurancesCount > 0 ? 'تتطلب تجديد فوري' : 'جميع التأمينات سارية')
                    ->descriptionIcon($expiredInsurancesCount > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                    ->chart($expiredInsurancesCount > 0 ? [1, 2, 1, 3, 2, 4, 3] : [0, 0, 0, 0, 0, 0, 0])
                    ->color($expiredInsurancesCount > 0 ? 'danger' : 'success'),
                $expiredInsurancesCount > 0 ? $insuranceUrl : null
            ),

            $addUrlIfExists(
                Stat::make('قطع الغيار', $sparePartsCount)
                    ->description($sparePartsCount >= 100 ? 'المخزون كافٍ' : 'المخزون منخفض')
                    ->descriptionIcon($sparePartsCount >= 100 ? 'heroicon-m-check-circle' : 'heroicon-m-exclamation-triangle')
                    ->chart($sparePartsCount >= 100 ? [100, 105, 110, 108, 115, 120, 118] : [50, 45, 40, 35, 30, 25, 20])
                    ->color($sparePartsCount >= 100 ? 'success' : 'warning'),
                $sparePartsUrl
            ),

            $addUrlIfExists(
                Stat::make('السائقين المتاحين', $availableDrivers)
                    ->description('جاهزين للعمل')
                    ->descriptionIcon('heroicon-m-user')
                    ->chart([10, 12, 15, 14, 18, 15, 17])
                    ->color('success'),
                $driversUrl
            ),
        ];
    }
}
