<?php

namespace App\Filament\Pages\Reports;

use BackedEnum;
use Filament\Pages\Page;

class ReportsIndex extends Page
{
    protected static ?string $navigationLabel = 'التقارير';
    
    protected static \UnitEnum|string|null $navigationGroup = 'التقارير';
    
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    
    protected static ?int $navigationSort = 1;
    
    protected string $view = 'filament.pages.reports.reports-index';

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }
}
