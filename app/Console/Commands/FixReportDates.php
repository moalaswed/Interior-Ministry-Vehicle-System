<?php

namespace App\Console\Commands;

use App\Models\Report;
use Illuminate\Console\Command;
use Carbon\Carbon;

class FixReportDates extends Command
{
    protected $signature = 'reports:fix-dates {--hour= : Specific hour to fix (e.g., 13 to convert to 03)}';
    protected $description = 'Fix report creation dates in the database. Use --hour=13 to convert 13:XX to 03:XX';

    public function handle()
    {
        $this->info('Checking reports for date issues...');
        
        $reports = Report::all();
        $fixed = 0;
        
        foreach ($reports as $report) {
            $needsUpdate = false;
            
            // Check if created_at is null or invalid
            if (!$report->created_at || $report->created_at->year < 2020) {
                // Set to current time if invalid
                $report->created_at = now();
                $needsUpdate = true;
                $this->info("Fixed invalid created_at for report ID: {$report->id}");
            } else {
                $hour = (int)$report->created_at->format('H');
                $targetHour = $this->option('hour');
                
                // If specific hour option is provided, convert that hour to 03
                if ($targetHour && $hour == (int)$targetHour) {
                    // Convert from targetHour:XX to 03:XX (subtract targetHour-3 hours)
                    $hoursToSubtract = $hour - 3;
                    $report->created_at = $report->created_at->subHours($hoursToSubtract);
                    $needsUpdate = true;
                    $this->info("Fixed time for report ID: {$report->id} - Changed hour from {$hour} to 03");
                } elseif (!$targetHour && $hour == 13) {
                    // Default: Convert from 13:XX to 03:XX (subtract 10 hours)
                    $report->created_at = $report->created_at->subHours(10);
                    $needsUpdate = true;
                    $this->info("Fixed time for report ID: {$report->id} - Changed hour from 13 to 03 (3 AM)");
                } elseif (!$targetHour && $hour == 12) {
                    // Convert from 12:XX PM to 03:XX AM (subtract 9 hours)
                    $report->created_at = $report->created_at->subHours(9);
                    $needsUpdate = true;
                    $this->info("Fixed time for report ID: {$report->id} - Changed hour from 12 to 03");
                }
            }
            
            // Ensure timestamps are properly set
            if (!$report->updated_at) {
                $report->updated_at = $report->created_at;
                $needsUpdate = true;
            }
            
            if ($needsUpdate) {
                $report->save();
                $fixed++;
            }
        }
        
        $this->info("Processed {$reports->count()} reports. Fixed {$fixed} issues.");
        
        return Command::SUCCESS;
    }
}
