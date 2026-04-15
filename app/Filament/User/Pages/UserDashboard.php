<?php

namespace App\Filament\User\Pages;

use Filament\Pages\Dashboard;

class UserDashboard extends Dashboard
{
    public function getTitle(): string
    {
        return 'لوحة تحكم المستخدم';
    }

    public function getSubheading(): ?string
    {
        return 'مرحباً بك في نظام إدارة المركبات';
    }
}