<?php

namespace Database\Seeders;

use App\Models\Lookup;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaintenanceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $maintenanceTypes = [
            ['value' => 'صيانة دورية', 'sort_order' => 1],
            ['value' => 'صيانة طارئة', 'sort_order' => 2],
            ['value' => 'صيانة وقائية', 'sort_order' => 3],
            ['value' => 'إصلاح عطل', 'sort_order' => 4],
            ['value' => 'تغيير زيت', 'sort_order' => 5],
            ['value' => 'فحص شامل', 'sort_order' => 6],
            ['value' => 'إصلاح كهربائي', 'sort_order' => 7],
            ['value' => 'إصلاح ميكانيكي', 'sort_order' => 8],
            ['value' => 'صيانة فرامل', 'sort_order' => 9],
            ['value' => 'صيانة إطارات', 'sort_order' => 10],
        ];

        foreach ($maintenanceTypes as $type) {
            Lookup::updateOrCreate(
                [
                    'type' => Lookup::MAINTENANCE_TYPE,
                    'value' => $type['value'],
                ],
                [
                    'sort_order' => $type['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
