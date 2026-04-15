<?php

namespace App\Filament\Resources\SparePartIssues\Pages;

use App\Filament\Resources\SparePartIssues\SparePartIssueResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSparePartIssue extends CreateRecord
{
    protected static string $resource = SparePartIssueResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // توليد ID جديد
        $lastId = \App\Models\SparePartIssue::max('id') ?? 0;
        $data['id'] = $lastId + 1;

        // التأكد من تعيين issued_by إذا لم يكن موجوداً
        if (!isset($data['issued_by']) || empty($data['issued_by'])) {
            $data['issued_by'] = auth()->id() ?? 1;
        }

        // التأكد من تعيين issue_date إذا لم يكن موجوداً
        if (!isset($data['issue_date']) || empty($data['issue_date'])) {
            $data['issue_date'] = now()->format('Y-m-d');
        }

        // التأكد من تعيين status إذا لم يكن موجوداً
        if (!isset($data['status']) || empty($data['status'])) {
            $data['status'] = 'issued';
        }

        return $data;
    }
}

