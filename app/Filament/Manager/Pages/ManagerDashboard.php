<?php

namespace App\Filament\Manager\Pages;

use Filament\Pages\Dashboard;

class ManagerDashboard extends Dashboard
{
    public function getTitle(): string
    {
        return 'لوحة تحكم المدير';
    }

    public function getSubheading(): ?string
    {
        return 'إدارة النظام ومراقبة الأداء';
    }
}