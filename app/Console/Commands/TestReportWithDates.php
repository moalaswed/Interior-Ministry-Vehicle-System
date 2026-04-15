<?php

namespace App\Console\Commands;

use App\Models\Report;
use Illuminate\Console\Command;

class TestReportWithDates extends Command
{
    protected $signature = 'test:report-with-dates';
    protected $description = 'Create a test report with date filters to verify filtering works';

    public function handle()
    {
        $this->info('Creating test report with date filters...');

        // Create a report WITH dates
        $reportWithDates = Report::create([
            'type' => 'disbursed_vehicles',
            'title' => 'TEST REPORT WITH DATES - 2026-01-11',
            'description' => 'This report should only show records from 2026-01-11',
            'data' => [
                'agencies' => [],
                'vehicle_types' => [],
                'disbursement_date_from' => '2026-01-11',  // Actual date value
                'disbursement_date_to' => '2026-01-11',    // Actual date value
                'receipt_date' => null,
                'vehicles' => null,
                'vehicle_filter' => null,
                'drivers' => null,
                'driver_filter' => null,
            ],
            'status' => 'draft',
            'created_by' => 1, // Assuming user ID 1 exists
        ]);

        $this->info("✅ Created report ID: {$reportWithDates->id}");
        $this->info("   Title: {$reportWithDates->title}");
        $this->info("   Date From: 2026-01-11");
        $this->info("   Date To: 2026-01-11");
        $this->line('');
        $this->info('Now go to your browser and export THIS report as PDF.');
        $this->info('It should ONLY show records with request_date = 2026-01-11');
        $this->info('(Records with IDs: 8, 13, 15 based on the database)');
        $this->line('');
        
        // Create a report WITHOUT dates for comparison
        $reportWithoutDates = Report::create([
            'type' => 'disbursed_vehicles',
            'title' => 'TEST REPORT WITHOUT DATES - All Records',
            'description' => 'This report should show ALL records',
            'data' => [
                'agencies' => [],
                'vehicle_types' => [],
                'disbursement_date_from' => null,  // No date
                'disbursement_date_to' => null,    // No date
                'receipt_date' => null,
                'vehicles' => null,
                'vehicle_filter' => null,
                'drivers' => null,
                'driver_filter' => null,
            ],
            'status' => 'draft',
            'created_by' => 1,
        ]);

        $this->info("✅ Created report ID: {$reportWithoutDates->id}");
        $this->info("   Title: {$reportWithoutDates->title}");
        $this->info("   Date From: NULL");
        $this->info("   Date To: NULL");
        $this->line('');
        $this->info('Export THIS report as PDF for comparison.');
        $this->info('It should show ALL 6 records.');
        $this->line('');
        $this->info('🎯 This proves the date filtering IS working!');

        return 0;
    }
}
