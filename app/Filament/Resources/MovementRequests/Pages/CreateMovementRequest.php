<?php

namespace App\Filament\Resources\MovementRequests\Pages;

use App\Filament\Resources\MovementRequests\MovementRequestResource;
use App\Models\MovementRequest;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateMovementRequest extends CreateRecord
{
    protected static string $resource = MovementRequestResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        
        // Auto-generate permit_no only if not provided
        if (empty($data['permit_no'])) {
            $data['permit_no'] = $this->generatePermitNo();
        }
        
        return $data;
    }

    protected function generatePermitNo(): string
    {
        // Get all numeric permit_no values
        $permitNos = MovementRequest::whereNotNull('permit_no')
            ->pluck('permit_no')
            ->filter(fn($no) => is_numeric($no))
            ->map(fn($no) => (int)$no)
            ->toArray();

        // Find the maximum numeric value
        $maxPermitNo = !empty($permitNos) ? max($permitNos) : 0;

        // Generate new permit_no (increment by 1)
        $newPermitNo = $maxPermitNo + 1;

        return (string)$newPermitNo;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

