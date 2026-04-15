<?php

namespace App\Observers;

use App\Models\Vehicle;
use App\Models\VehicleDecommission;
use App\Models\VehicleStatusHistory;
use Illuminate\Support\Facades\Auth;

class VehicleObserver
{
    /**
     * Handle the Vehicle "updated" event.
     */
    public function updated(Vehicle $vehicle): void
    {
        // Check if current_status changed to "decommissioned" (مخردة)
        if ($vehicle->wasChanged('current_status')) {
            $oldStatus = $vehicle->getOriginal('current_status');
            $newStatus = $vehicle->current_status;

            // If status changed to "decommissioned" (مخردة) from any other status
            // (excluding if it was already decommissioned)
            if ($oldStatus !== 'decommissioned' && $newStatus === 'decommissioned') {
                // Get the reason from the most recent VehicleStatusHistory record
                // The history record is created just before the vehicle update, so it should exist
                $statusHistory = VehicleStatusHistory::where('vehicle_id', $vehicle->id)
                    ->where('to_status', 'decommissioned')
                    ->where('from_status', $oldStatus)
                    ->latest('changed_at')
                    ->first();
                
                // If not found, try without from_status filter (in case of timing issues)
                if (!$statusHistory) {
                    $statusHistory = VehicleStatusHistory::where('vehicle_id', $vehicle->id)
                        ->where('to_status', 'decommissioned')
                        ->latest('changed_at')
                        ->first();
                }
                
                $reason = $statusHistory && $statusHistory->reason 
                    ? $statusHistory->reason 
                    : 'تم تغيير الحالة إلى مخردة تلقائياً';
                
                $this->createDecommissionRecord($vehicle, $reason);
            }
        }
    }

    /**
     * Create a VehicleDecommission record if it doesn't already exist
     */
    protected function createDecommissionRecord(Vehicle $vehicle, string $reason): void
    {
        // Check if a decommission record already exists for this vehicle
        $existingDecommission = VehicleDecommission::where('vehicle_id', $vehicle->id)->first();

        if (!$existingDecommission) {
            // Create a new VehicleDecommission record
            // Include agency_id from the vehicle to match the agency field
            VehicleDecommission::create([
                'id' => $vehicle->id, // Using vehicle ID as decommission ID
                'vehicle_id' => $vehicle->id,
                'agency_id' => $vehicle->agency_id, // Set agency_id from vehicle
                'decommission_at' => now(),
                'reason' => $reason,
                'status' => 'PENDING',
                'created_by' => Auth::id() ?? 1,
            ]);
        }
    }
}
