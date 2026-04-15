<?php

namespace App\Services;

use App\Models\Accident;
use App\Models\Agency;
use App\Models\Driver;
use App\Models\DriverAssignment;
use App\Models\MaintenanceWorkOrder;
use App\Models\MovementRequest;
use App\Models\Report;
use App\Models\SparePartIssue;
use App\Models\SparePart;
use App\Models\Warehouse;
use App\Models\Tamleek;
use App\Models\Vehicle;
use App\Models\VehicleAcquisition;
use App\Models\VehicleDecommission;
use App\Models\VehicleInsurance;
use App\Models\VehicleLicense;
use App\Models\VehiclePurchaseRequest;
use Illuminate\Support\Collection;

class ReportDataService
{
    /**
     * Get report data based on report type and filters
     */
    public function getReportData(Report $report): array
    {
        $filters = $report->data ?? [];
        $type = $report->type;

        // Log report data for debugging
        \Log::info('getReportData called', [
            'report_id' => $report->id,
            'report_type' => $type,
            'filters' => $filters,
            'filters_count' => count($filters),
            'filters_keys' => array_keys($filters),
            'has_vehicle_types' => isset($filters['vehicle_types']),
            'vehicle_types' => $filters['vehicle_types'] ?? 'not set',
            'vehicle_types_is_array' => is_array($filters['vehicle_types'] ?? null),
            'vehicle_types_count' => is_array($filters['vehicle_types'] ?? null) ? count($filters['vehicle_types']) : 'N/A',
            'has_license_status' => isset($filters['license_status']),
            'license_status' => $filters['license_status'] ?? 'not set',
            'has_insurance_status' => isset($filters['insurance_status']),
            'insurance_status' => $filters['insurance_status'] ?? 'not set',
        ]);

        $result = match ($type) {
            'disbursed_vehicles' => $this->getDisbursedVehiclesData($filters),
            'licensed_insured_vehicles' => $this->getLicensedInsuredVehiclesData($filters),
            'maintenance' => $this->getMaintenanceData($filters),
            'spare_parts' => $this->getSparePartsData($filters),
            'drivers' => $this->getDriversData($filters),
            'accidents' => $this->getAccidentsData($filters),
            'scrapped_vehicles' => $this->getScrappedVehiclesData($filters),
            default => [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ],
        };

        // Ensure the result has the correct structure
        if (!isset($result['summary'])) {
            $result['summary'] = ['total' => 0];
        }
        if (!isset($result['columns'])) {
            $result['columns'] = [];
        }
        if (!isset($result['data'])) {
            $result['data'] = [];
        }

        return $result;
    }

    /**
     * Get disbursed vehicles data (from movement_requests table)
     */
    protected function getDisbursedVehiclesData(array $filters): array
    {
        try {
            // First, check if there are any records in the table at all
            $totalRecordsInTable = MovementRequest::count();
            
            // Get sample data to see what's actually in the database
            $sampleRecords = MovementRequest::select('id', 'request_date', 'vehicle_id', 'requesting_agency_id')
                ->limit(5)
                ->get()
                ->toArray();
            
            \Log::info('Total records in movement_requests table', [
                'count' => $totalRecordsInTable,
                'sample_records' => $sampleRecords,
            ]);

            // Start building query with eager loading for all relationships
            $query = MovementRequest::with([
                'vehicle.agency',
                'requestingAgency',
                'driver'
            ]);

            // Filter by agencies - يمكن الفلترة حسب جهة المركبة أو جهة الطلب
            // تطبق جميع الفلاتر معاً (AND) - يجب أن تطابق السجل جميع الشروط
            $hasAgenciesFilter = false;
            $agencies = [];
            
            if (isset($filters['agencies'])) {
                if (is_array($filters['agencies'])) {
                    $agencies = array_values(array_filter($filters['agencies'], function($value) {
                        return !empty($value) && $value !== null && $value !== '';
                    }));
                    $hasAgenciesFilter = count($agencies) > 0;
                } elseif (!empty($filters['agencies'])) {
                    // Handle case where it might be a single value instead of array
                    $agencies = [$filters['agencies']];
                    $hasAgenciesFilter = true;
                }
            }
            
            if ($hasAgenciesFilter) {
                \Log::info('✅ Applying agencies filter', [
                    'agencies' => $agencies,
                    'original_filter' => $filters['agencies'],
                    'count' => count($agencies),
                ]);
                
                $query->where(function ($q) use ($agencies) {
                    // فلترة حسب جهة المركبة
                    $q->whereHas('vehicle', function ($subQ) use ($agencies) {
                        $subQ->whereIn('agency_id', $agencies);
                    })
                    // أو حسب جهة الطلب
                    ->orWhereIn('requesting_agency_id', $agencies);
                });
            } else {
                \Log::info('❌ Agencies filter not applied', [
                    'agencies_exists' => isset($filters['agencies']),
                    'agencies' => $filters['agencies'] ?? 'not set',
                    'agencies_type' => gettype($filters['agencies'] ?? null),
                    'is_array' => is_array($filters['agencies'] ?? null),
                    'count' => is_array($filters['agencies'] ?? null) ? count($filters['agencies']) : 'N/A',
                ]);
            }

            // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
            // Check if vehicle_types filter exists and has values
            $hasVehicleTypesFilter = false;
            $vehicleTypes = [];
            
            if (isset($filters['vehicle_types'])) {
                if (is_array($filters['vehicle_types'])) {
                    $vehicleTypes = array_values(array_filter($filters['vehicle_types'], function($value) {
                        return !empty($value) && $value !== null && $value !== '';
                    }));
                    $hasVehicleTypesFilter = count($vehicleTypes) > 0;
                } elseif (!empty($filters['vehicle_types'])) {
                    // Handle case where it might be a single value instead of array
                    $vehicleTypes = [$filters['vehicle_types']];
                    $hasVehicleTypesFilter = true;
                }
            }
            
            if ($hasVehicleTypesFilter) {
                \Log::info('✅ Applying vehicle type filter', [
                    'vehicle_types' => $vehicleTypes,
                    'original_filter' => $filters['vehicle_types'],
                    'count' => count($vehicleTypes),
                ]);
                
                // Only include movement requests that have a vehicle with the specified type
                $query->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereNotNull('vehicle_type')
                      ->whereIn('vehicle_type', $vehicleTypes);
                });
            } else {
                \Log::info('❌ Vehicle type filter not applied', [
                    'vehicle_types_exists' => isset($filters['vehicle_types']),
                    'vehicle_types' => $filters['vehicle_types'] ?? 'not set',
                    'vehicle_types_type' => gettype($filters['vehicle_types'] ?? null),
                    'is_array' => is_array($filters['vehicle_types'] ?? null),
                    'count' => is_array($filters['vehicle_types'] ?? null) ? count($filters['vehicle_types']) : 'N/A',
                ]);
            }

            // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
            if (isset($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
                // تنظيف مصفوفة المركبات من القيم الفارغة
                $vehicles = array_filter($filters['vehicles'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                });
                
                if (!empty($vehicles)) {
                    $query->whereIn('vehicle_id', $vehicles);
                }
            }

            // Filter by disbursement date from - تطبق مع باقي الفلاتر (AND)
            // Strictly enforce date filtering - if dates are provided, they must be valid
            $dateFrom = null;
            $dateTo = null;
            $hasDateFilter = false;
            
            // Log incoming filters for debugging
            \Log::info('Disbursed Vehicles Date Filters', [
                'disbursement_date_from' => $filters['disbursement_date_from'] ?? 'not set',
                'disbursement_date_to' => $filters['disbursement_date_to'] ?? 'not set',
                'all_filters' => $filters,
            ]);
            
            if (!empty($filters['disbursement_date_from'])) {
                $hasDateFilter = true;
                $dateFrom = $this->parseDateToCarbon($filters['disbursement_date_from']);
                \Log::info('Parsed date_from', [
                    'original' => $filters['disbursement_date_from'],
                    'parsed' => $dateFrom ? $dateFrom->format('Y-m-d') : 'null',
                ]);
                if (!$dateFrom) {
                    \Log::warning('Invalid date_from filter provided', ['date' => $filters['disbursement_date_from']]);
                    // Return empty result if date filter is invalid
                    return [
                        'summary' => ['total' => 0],
                        'columns' => ['رقم الطلب', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'اسم المستلم', 'رقم التصريح', 'تاريخ الطلب', 'الحالة'],
                        'data' => [],
                    ];
                }
            }

            // Filter by disbursement date to - تطبق مع باقي الفلاتر (AND)
            if (!empty($filters['disbursement_date_to'])) {
                $hasDateFilter = true;
                $dateTo = $this->parseDateToCarbon($filters['disbursement_date_to']);
                \Log::info('Parsed date_to', [
                    'original' => $filters['disbursement_date_to'],
                    'parsed' => $dateTo ? $dateTo->format('Y-m-d') : 'null',
                ]);
                if (!$dateTo) {
                    \Log::warning('Invalid date_to filter provided', ['date' => $filters['disbursement_date_to']]);
                    // Return empty result if date filter is invalid
                    return [
                        'summary' => ['total' => 0],
                        'columns' => ['رقم الطلب', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'اسم المستلم', 'رقم التصريح', 'تاريخ الطلب', 'الحالة'],
                        'data' => [],
                    ];
                }
            }

            // Validate date range - date_from should not be after date_to
            if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
                \Log::warning('Invalid date range: date_from is after date_to', [
                    'date_from' => $dateFrom->format('Y-m-d'),
                    'date_to' => $dateTo->format('Y-m-d'),
                ]);
                // Return empty result for invalid date range
                return [
                    'summary' => ['total' => 0],
                    'columns' => ['رقم الطلب', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'اسم المستلم', 'رقم التصريح', 'تاريخ الطلب', 'الحالة'],
                    'data' => [],
                ];
            }

            // Apply date filters - exclude NULL dates when date filters are applied
            if ($hasDateFilter) {
                \Log::info('✅ DATE FILTER IS ACTIVE - Applying date filters to request_date', [
                    'hasDateFilter' => $hasDateFilter,
                    'dateFrom' => $dateFrom ? $dateFrom->format('Y-m-d H:i:s') : 'null',
                    'dateTo' => $dateTo ? $dateTo->format('Y-m-d H:i:s') : 'null',
                    'message' => 'Filtering records where request_date is between the selected dates',
                ]);
                
                // Exclude NULL dates when date filters are applied
                $query->whereNotNull('request_date');
                
                if ($dateFrom) {
                    // Use where with date comparison for better accuracy
                    $query->where('request_date', '>=', $dateFrom->startOfDay());
                    \Log::info('Applied WHERE request_date >= ' . $dateFrom->startOfDay()->format('Y-m-d H:i:s'));
                }
                
                if ($dateTo) {
                    // Use where with date comparison for better accuracy
                    $query->where('request_date', '<=', $dateTo->endOfDay());
                    \Log::info('Applied WHERE request_date <= ' . $dateTo->endOfDay()->format('Y-m-d H:i:s'));
                }
            } else {
                \Log::info('❌ NO DATE FILTER - Showing all records because no dates were selected', [
                    'disbursement_date_from' => $filters['disbursement_date_from'] ?? 'not provided',
                    'disbursement_date_to' => $filters['disbursement_date_to'] ?? 'not provided',
                    'message' => 'To filter by date, please select dates when creating the report',
                ]);
            }


            // Filter by receipt date - تطبق مع باقي الفلاتر (AND)
            if (!empty($filters['receipt_date'])) {
                $receiptDate = $this->parseDateToCarbon($filters['receipt_date']);
                if ($receiptDate) {
                    $query->whereDate('request_date', $receiptDate->format('Y-m-d'));
                }
            }

            // Filter by drivers - تطبق مع باقي الفلاتر (AND)
            if (!empty($filters['drivers']) && is_array($filters['drivers']) && !empty($filters['drivers']) && ($filters['driver_filter'] ?? 'all') === 'specific') {
                $drivers = array_filter($filters['drivers'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                });
                
                if (!empty($drivers)) {
                    $query->whereIn('driver_id', $drivers);
                }
            }

            // Log the SQL query before execution for debugging
            \Log::info('Movement Requests Query Before Execution', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings(),
                'filters' => $filters,
                'filters_summary' => [
                    'has_agencies_filter' => isset($filters['agencies']) && is_array($filters['agencies']) && count($filters['agencies']) > 0,
                    'agencies' => $filters['agencies'] ?? 'not set',
                    'agencies_count' => isset($filters['agencies']) && is_array($filters['agencies']) ? count($filters['agencies']) : 0,
                    'has_vehicle_types_filter' => isset($filters['vehicle_types']) && is_array($filters['vehicle_types']) && count($filters['vehicle_types']) > 0,
                    'vehicle_types' => $filters['vehicle_types'] ?? 'not set',
                    'has_date_from' => !empty($filters['disbursement_date_from']),
                    'has_date_to' => !empty($filters['disbursement_date_to']),
                    'has_vehicles_filter' => !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific',
                ],
            ]);

            // Execute query and get results
            $movementRequests = $query->get();

            // Debug: Log query results
            \Log::info('Movement Requests Query Results', [
                'total_found' => $movementRequests->count(),
                'filters_applied' => $filters,
                'sample_record' => $movementRequests->first() ? [
                    'id' => $movementRequests->first()->id,
                    'vehicle_id' => $movementRequests->first()->vehicle_id,
                    'request_date' => $movementRequests->first()->request_date?->format('Y-m-d'),
                    'status' => $movementRequests->first()->status,
                ] : 'No records found',
                'all_ids' => $movementRequests->pluck('id')->toArray(),
            ]);

            // If date filters are applied and no results found, return empty (don't fallback to all records)
            $hasDateFilter = !empty($filters['disbursement_date_from']) || !empty($filters['disbursement_date_to']);
            if ($movementRequests->isEmpty() && $hasDateFilter) {
                \Log::info('No records found with date filters applied - returning empty result', [
                    'date_from' => $filters['disbursement_date_from'] ?? null,
                    'date_to' => $filters['disbursement_date_to'] ?? null,
                ]);
                // Return empty result - date filters were applied but no data matches
            }

            // Map data with proper null handling and error catching
            $data = [];
            $processedCount = 0;
            $errorCount = 0;
            
            foreach ($movementRequests as $request) {
                try {
                    // Ensure relationships are loaded
                    if (!$request->relationLoaded('vehicle')) {
                        $request->load('vehicle.agency');
                    }
                    if (!$request->relationLoaded('requestingAgency')) {
                        $request->load('requestingAgency');
                    }

                    $row = [
                        (string)($request->id ?? ''),
                        (string)($request->vehicle_id ?? ''),
                        (string)($request->vehicle?->military_no ?? ''),
                        (string)($request->vehicle?->vehicle_type ?? ''),
                        (string)($request->requestingAgency?->agency_name ?? $request->vehicle?->agency?->agency_name ?? ''),
                        (string)($request->recipient_name ?? ''),
                        (string)($request->permit_no ?? ''),
                        $request->request_date ? $request->request_date->format('Y-m-d') : '',
                        $this->translateStatus($request->status ?? ''),
                    ];
                    
                    $data[] = $row;
                    $processedCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                    \Log::error('Error mapping movement request data', [
                        'request_id' => $request->id ?? 'unknown',
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                    // Return row with available data on error
                    $data[] = [
                        (string)($request->id ?? ''),
                        (string)($request->vehicle_id ?? ''),
                        '',
                        '',
                        '',
                        (string)($request->recipient_name ?? ''),
                        '',
                        '',
                        '',
                    ];
                }
            }

            // Log final data count
            \Log::info('Final mapped data count', [
                'data_count' => count($data),
                'movement_requests_count' => $movementRequests->count(),
                'processed_count' => $processedCount,
                'error_count' => $errorCount,
            ]);

            return [
                'summary' => [
                    'total' => count($data),
                ],
                'columns' => ['رقم الطلب', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة الطالبة', 'اسم المستلم', 'رقم التصريح', 'تاريخ الصرف', 'الحالة'],
                'data' => $data,
            ];
        } catch (\Exception $e) {
            \Log::error('Error in getDisbursedVehiclesData', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'filters' => $filters,
            ]);

            // Return empty result on error
            return [
                'summary' => [
                    'total' => 0,
                ],
                'columns' => ['رقم الطلب', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة الطالبة', 'اسم المستلم', 'رقم التصريح', 'تاريخ الصرف', 'الحالة'],
                'data' => [],
            ];
        }
    }

    /**
     * Translate status from English to Arabic
     */
    protected function translateStatus(string $status): string
    {
        return match ($status) {
            'DRAFT' => 'مسودة',
            'PENDING' => 'قيد الانتظار',
            'APPROVED' => 'موافق عليه',
            'REJECTED' => 'مرفوض',
            'IN_PROGRESS' => 'قيد التنفيذ',
            'COMPLETED' => 'مكتمل',
            'CANCELLED' => 'ملغي',
            'ACTIVE' => 'نشط',
            'EXPIRED' => 'منتهي',
            default => $status,
        };
    }

    /**
     * Parse date from various formats to Carbon instance
     */
    protected function parseDateToCarbon($date): ?\Carbon\Carbon
    {
        if (empty($date)) {
            return null;
        }

        try {
            // If it's already a Carbon instance, return as is
            if ($date instanceof \Carbon\Carbon) {
                return $date;
            }

            // If it's an array (from DatePicker), extract the date value
            if (is_array($date)) {
                $date = $date['date'] ?? $date[0] ?? null;
                if (empty($date)) {
                    return null;
                }
            }

            // Convert to string if it's an object
            if (is_object($date)) {
                $date = (string) $date;
            }

            // If it's already in Y-m-d format, parse it
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
            }

            // Try to parse from d/m/Y format (common in DatePicker)
            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $date, $matches)) {
                return \Carbon\Carbon::createFromFormat('d/m/Y', $date)->startOfDay();
            }

            // Try ISO format (2026-01-11T00:00:00.000000Z or similar)
            if (preg_match('/^\d{4}-\d{2}-\d{2}T/', $date)) {
                return \Carbon\Carbon::parse($date)->startOfDay();
            }

            // Try Carbon parsing for other formats
            $parsed = \Carbon\Carbon::parse($date);
            return $parsed->startOfDay();
        } catch (\Exception $e) {
            // Log error but don't break the query
            \Log::warning('Failed to parse date', [
                'date' => is_array($date) ? json_encode($date) : (string)$date,
                'date_type' => gettype($date),
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Get licensed and insured vehicles data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getLicensedInsuredVehiclesData(array $filters): array
    {
        $licensedQuery = VehicleLicense::with('vehicle');
        $insuredQuery = VehicleInsurance::with('vehicle');

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (licensed_insured_vehicles)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            $licensedQuery->whereHas('vehicle', function ($q) use ($agencies) {
                $q->whereIn('agency_id', $agencies);
            });
            $insuredQuery->whereHas('vehicle', function ($q) use ($agencies) {
                $q->whereIn('agency_id', $agencies);
            });
        }

        // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $licensedQuery->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
                $insuredQuery->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $licensedQuery->whereIn('vehicle_id', $vehicles);
                $insuredQuery->whereIn('vehicle_id', $vehicles);
            }
        }

        // Filter by expiration date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['expires_at_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['expires_at_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid expires_at_from filter provided', ['date' => $filters['expires_at_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by expiration date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['expires_at_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['expires_at_to']);
            if (!$dateTo) {
                \Log::warning('Invalid expires_at_to filter provided', ['date' => $filters['expires_at_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid expiration date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Filter by general date_from and date_to - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $licensedQuery->whereNotNull('expires_at');
            $insuredQuery->whereNotNull('expires_at');
            
            if ($dateFrom) {
                $licensedQuery->whereDate('expires_at', '>=', $dateFrom->format('Y-m-d'));
                $insuredQuery->whereDate('expires_at', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $licensedQuery->whereDate('expires_at', '<=', $dateTo->format('Y-m-d'));
                $insuredQuery->whereDate('expires_at', '<=', $dateTo->format('Y-m-d'));
            }
        }

        // Apply general date filters on expires_at (تاريخ الانتهاء) - تطبق مع باقي الفلاتر (AND)
        if ($hasGeneralDateFilter) {
            $licensedQuery->whereNotNull('expires_at');
            $insuredQuery->whereNotNull('expires_at');
            
            if ($generalDateFrom) {
                $licensedQuery->whereDate('expires_at', '>=', $generalDateFrom->format('Y-m-d'));
                $insuredQuery->whereDate('expires_at', '>=', $generalDateFrom->format('Y-m-d'));
            }
            
            if ($generalDateTo) {
                $licensedQuery->whereDate('expires_at', '<=', $generalDateTo->format('Y-m-d'));
                $insuredQuery->whereDate('expires_at', '<=', $generalDateTo->format('Y-m-d'));
            }
            
            \Log::info('✅ Applying general date filter on expires_at', [
                'date_from' => $generalDateFrom ? $generalDateFrom->format('Y-m-d') : null,
                'date_to' => $generalDateTo ? $generalDateTo->format('Y-m-d') : null,
            ]);
        }

        // Filter by license status - تطبق مع باقي الفلاتر (AND)
        \Log::info('🔍 Checking license status filter', [
            'license_status_exists' => isset($filters['license_status']),
            'license_status' => $filters['license_status'] ?? 'not set',
            'license_status_type' => gettype($filters['license_status'] ?? null),
            'license_status_empty' => empty($filters['license_status'] ?? null),
            'all_filter_keys' => array_keys($filters),
        ]);
        
        if (!empty($filters['license_status'])) {
            $licenseStatus = strtoupper(trim($filters['license_status'])); // Ensure uppercase to match database enum
            \Log::info('✅ Applying license status filter', [
                'license_status' => $licenseStatus,
                'original_filter' => $filters['license_status'],
                'query_before_count' => $licensedQuery->count(),
            ]);
            $licensedQuery->where('status', $licenseStatus);
            \Log::info('✅ License status filter applied', [
                'query_after_count' => $licensedQuery->count(),
            ]);
        } else {
            \Log::warning('❌ License status filter not applied - value is empty or not set', [
                'license_status_exists' => isset($filters['license_status']),
                'license_status' => $filters['license_status'] ?? 'not set',
                'license_status_type' => gettype($filters['license_status'] ?? null),
            ]);
        }

        // Filter by insurance status - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['insurance_status'])) {
            $insuredQuery->where('status', $filters['insurance_status']);
        }

        $licensed = $licensedQuery->get();
        $insured = $insuredQuery->get();

        return [
            'summary' => [
                'عدد المركبات المرخصة' => $licensed->count(),
                'عدد المركبات المؤمنة' => $insured->count(),
            ],
            'licensed' => [
                'columns' => ['رقم المركبة', 'الرقم العسكري', 'رقم الرخصة', 'تاريخ الانتهاء', 'الحالة'],
                'data' => $licensed->map(fn($v) => [
                    $v->vehicle_id ?? '',
                    $v->vehicle->military_no ?? '',
                    $v->license_no ?? '',
                    $v->expires_at?->format('Y-m-d') ?? '',
                    $this->translateStatus($v->status ?? ''),
                ])->toArray(),
            ],
            'insured' => [
                'columns' => ['رقم المركبة', 'الرقم العسكري', 'رقم البوليصة', 'الشركة', 'تاريخ الانتهاء', 'الحالة'],
                'data' => $insured->map(fn($v) => [
                    $v->vehicle_id ?? '',
                    $v->vehicle->military_no ?? '',
                    $v->policy_no ?? '',
                    $v->provider ?? '',
                    $v->expires_at?->format('Y-m-d') ?? '',
                    $this->translateStatus($v->status ?? ''),
                ])->toArray(),
            ],
        ];
    }

    /**
     * Get maintenance data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getMaintenanceData(array $filters): array
    {
        $query = MaintenanceWorkOrder::with(['vehicle', 'vehicle.agency']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (maintenance)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            $query->whereHas('vehicle', function ($q) use ($agencies) {
                $q->whereIn('agency_id', $agencies);
            });
        }

        // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $query->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $query->whereIn('vehicle_id', $vehicles);
            }
        }

        // Filter by opened_at and closed_at dates - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $openedDateFrom = null;
        $openedDateTo = null;
        $closedDateFrom = null;
        $closedDateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['opened_at_from'])) {
            $hasDateFilter = true;
            $openedDateFrom = $this->parseDateToCarbon($filters['opened_at_from']);
            if (!$openedDateFrom) {
                \Log::warning('Invalid opened_at_from filter provided', ['date' => $filters['opened_at_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['opened_at_to'])) {
            $hasDateFilter = true;
            $openedDateTo = $this->parseDateToCarbon($filters['opened_at_to']);
            if (!$openedDateTo) {
                \Log::warning('Invalid opened_at_to filter provided', ['date' => $filters['opened_at_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['closed_at_from'])) {
            $hasDateFilter = true;
            $closedDateFrom = $this->parseDateToCarbon($filters['closed_at_from']);
            if (!$closedDateFrom) {
                \Log::warning('Invalid closed_at_from filter provided', ['date' => $filters['closed_at_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['closed_at_to'])) {
            $hasDateFilter = true;
            $closedDateTo = $this->parseDateToCarbon($filters['closed_at_to']);
            if (!$closedDateTo) {
                \Log::warning('Invalid closed_at_to filter provided', ['date' => $filters['closed_at_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date ranges
        if ($openedDateFrom && $openedDateTo && $openedDateFrom->gt($openedDateTo)) {
            \Log::warning('Invalid opened_at date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }
        if ($closedDateFrom && $closedDateTo && $closedDateFrom->gt($closedDateTo)) {
            \Log::warning('Invalid closed_at date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            if ($openedDateFrom || $openedDateTo) {
                $query->whereNotNull('opened_at');
                if ($openedDateFrom) {
                    $query->whereDate('opened_at', '>=', $openedDateFrom->format('Y-m-d'));
                }
                if ($openedDateTo) {
                    $query->whereDate('opened_at', '<=', $openedDateTo->format('Y-m-d'));
                }
            }
            
            if ($closedDateFrom || $closedDateTo) {
                $query->whereNotNull('closed_at');
                if ($closedDateFrom) {
                    $query->whereDate('closed_at', '>=', $closedDateFrom->format('Y-m-d'));
                }
                if ($closedDateTo) {
                    $query->whereDate('closed_at', '<=', $closedDateTo->format('Y-m-d'));
                }
            }
        }

        // Filter by general date_from and date_to on closed_at (تاريخ الإغلاق) - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply general date filters on closed_at (تاريخ الإغلاق) - تطبق مع باقي الفلاتر (AND)
        if ($hasGeneralDateFilter) {
            $query->whereNotNull('closed_at');
            
            if ($generalDateFrom) {
                $query->whereDate('closed_at', '>=', $generalDateFrom->format('Y-m-d'));
            }
            
            if ($generalDateTo) {
                $query->whereDate('closed_at', '<=', $generalDateTo->format('Y-m-d'));
            }
            
            \Log::info('✅ Applying general date filter on closed_at (maintenance)', [
                'date_from' => $generalDateFrom ? $generalDateFrom->format('Y-m-d') : null,
                'date_to' => $generalDateTo ? $generalDateTo->format('Y-m-d') : null,
            ]);
        }

        // Filter by status - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['status'])) {
            $status = strtoupper(trim($filters['status'])); // Ensure uppercase to match database enum
            \Log::info('✅ Applying status filter (maintenance)', [
                'status' => $status,
                'original_filter' => $filters['status'],
            ]);
            $query->where('status', $status);
        } else {
            \Log::info('❌ Status filter not applied (maintenance)', [
                'status_exists' => isset($filters['status']),
                'status' => $filters['status'] ?? 'not set',
            ]);
        }

        // Filter by work order type - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['wo_type'])) {
            $woType = trim($filters['wo_type']); // Use the value as-is from lookup table
            \Log::info('✅ Applying wo_type filter (maintenance)', [
                'wo_type' => $woType,
                'original_filter' => $filters['wo_type'],
            ]);
            $query->where('wo_type', $woType);
        } else {
            \Log::info('❌ wo_type filter not applied (maintenance)', [
                'wo_type_exists' => isset($filters['wo_type']),
                'wo_type' => $filters['wo_type'] ?? 'not set',
            ]);
        }

        $workOrders = $query->get();

        return [
            'summary' => [
                'total' => $workOrders->count(),
                'by_status' => $workOrders->groupBy('status')->map->count()->toArray(),
            ],
            'columns' => ['رقم أمر العمل', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'نوع الصيانة', 'تاريخ الفتح', 'تاريخ الإغلاق', 'الحالة'],
            'data' => $workOrders->map(function ($wo) {
                return [
                    $wo->id ?? '',
                    $wo->vehicle_id ?? '',
                    $wo->vehicle->military_no ?? '',
                    $wo->vehicle->vehicle_type ?? '',
                    $this->translateMaintenanceType($wo->wo_type ?? ''),
                    $wo->opened_at?->format('Y-m-d') ?? '',
                    $wo->closed_at?->format('Y-m-d') ?? '',
                    $this->translateMaintenanceStatus($wo->status ?? ''),
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate maintenance type from English to Arabic
     */
    protected function translateMaintenanceType(string $type): string
    {
        return match ($type) {
            'PREVENTIVE' => 'وقائية',
            'CORRECTIVE' => 'تصحيحية',
            'EMERGENCY' => 'طارئة',
            default => $type,
        };
    }

    /**
     * Translate maintenance status from English to Arabic
     */
    protected function translateMaintenanceStatus(string $status): string
    {
        return match ($status) {
            'OPEN' => 'مفتوح',
            'IN_PROGRESS' => 'قيد التنفيذ',
            'CLOSED' => 'مغلق',
            'CANCELLED' => 'ملغي',
            default => $status,
        };
    }

    /**
     * Get spare parts data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getSparePartsData(array $filters): array
    {
        $query = SparePartIssue::with(['sparePart', 'warehouse']);

        // Filter by warehouses - تطبق مع باقي الفلاتر (AND)
        $hasWarehousesFilter = false;
        $warehouses = [];

        if (isset($filters['warehouses'])) {
            if (is_array($filters['warehouses'])) {
                $warehouses = array_values(array_filter($filters['warehouses'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasWarehousesFilter = count($warehouses) > 0;
            } elseif (!empty($filters['warehouses'])) {
                $warehouses = [$filters['warehouses']];
                $hasWarehousesFilter = true;
            }
        }

        if ($hasWarehousesFilter) {
            \Log::info('✅ Applying warehouses filter (spare_parts)', [
                'warehouses' => $warehouses,
                'count' => count($warehouses),
            ]);

            $query->whereIn('warehouse_id', $warehouses);
        } else {
            \Log::info('❌ Warehouses filter not applied (spare_parts)', [
                'warehouses_exists' => isset($filters['warehouses']),
                'warehouses' => $filters['warehouses'] ?? 'not set',
                'warehouses_type' => gettype($filters['warehouses'] ?? null),
                'is_array' => is_array($filters['warehouses'] ?? null),
            ]);
        }

        // Filter by specific spare parts - تطبق مع باقي الفلاتر (AND)
        $hasSparePartsFilter = false;
        $spareParts = [];

        if (isset($filters['spare_parts']) && ($filters['spare_part_filter'] ?? 'all') === 'specific') {
            if (is_array($filters['spare_parts'])) {
                $spareParts = array_values(array_filter($filters['spare_parts'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasSparePartsFilter = count($spareParts) > 0;
            } elseif (!empty($filters['spare_parts'])) {
                $spareParts = [$filters['spare_parts']];
                $hasSparePartsFilter = true;
            }
        }

        if ($hasSparePartsFilter) {
            \Log::info('✅ Applying spare parts filter (spare_parts)', [
                'spare_parts' => $spareParts,
                'count' => count($spareParts),
                'spare_part_filter' => $filters['spare_part_filter'] ?? 'not set',
            ]);

            $query->whereIn('spare_part_id', $spareParts);
        } else {
            \Log::info('❌ Spare parts filter not applied (spare_parts)', [
                'spare_parts_exists' => isset($filters['spare_parts']),
                'spare_parts' => $filters['spare_parts'] ?? 'not set',
                'spare_parts_type' => gettype($filters['spare_parts'] ?? null),
                'is_array' => is_array($filters['spare_parts'] ?? null),
                'spare_part_filter' => $filters['spare_part_filter'] ?? 'not set',
            ]);
        }

        // Filter by issue date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['issue_date_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['issue_date_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid issue_date_from filter provided', ['date' => $filters['issue_date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by issue date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['issue_date_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['issue_date_to']);
            if (!$dateTo) {
                \Log::warning('Invalid issue_date_to filter provided', ['date' => $filters['issue_date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid issue date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $query->whereNotNull('issue_date');
            
            if ($dateFrom) {
                $query->whereDate('issue_date', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $query->whereDate('issue_date', '<=', $dateTo->format('Y-m-d'));
            }
        }

        // Filter by general date_from and date_to on issue_date - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply general date filters on issue_date (تاريخ الصرف) - تطبق مع باقي الفلاتر (AND)
        if ($hasGeneralDateFilter) {
            $query->whereNotNull('issue_date');
            
            if ($generalDateFrom) {
                $query->whereDate('issue_date', '>=', $generalDateFrom->format('Y-m-d'));
            }
            
            if ($generalDateTo) {
                $query->whereDate('issue_date', '<=', $generalDateTo->format('Y-m-d'));
            }
            
            \Log::info('✅ Applying general date filter on issue_date (spare_parts)', [
                'date_from' => $generalDateFrom ? $generalDateFrom->format('Y-m-d') : null,
                'date_to' => $generalDateTo ? $generalDateTo->format('Y-m-d') : null,
            ]);
        }

        // Filter by status - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['status'])) {
            \Log::info('✅ Applying status filter (spare_parts)', [
                'status' => $filters['status'],
            ]);
            $query->where('status', $filters['status']);
        } else {
            \Log::info('❌ Status filter not applied (spare_parts)', [
                'status_exists' => isset($filters['status']),
                'status' => $filters['status'] ?? 'not set',
            ]);
        }

        $issues = $query->get();

        // Get warehouse statistics
        $warehouseStats = [];
        $warehouseIds = $issues->pluck('warehouse_id')->unique();
        
        foreach ($warehouseIds as $warehouseId) {
            $warehouseIssues = $issues->where('warehouse_id', $warehouseId);
            $warehouse = Warehouse::find($warehouseId);
            
            if ($warehouse) {
                $uniqueSpareParts = $warehouseIssues->pluck('spare_part_id')->unique()->count();
                $totalQuantity = $warehouseIssues->sum('qty');
                
                // Get spare part types (using unit as type indicator, or name if no unit)
                $sparePartTypes = $warehouseIssues->map(function ($issue) {
                    return $issue->sparePart->unit ?? 'غير محدد';
                })->unique()->values()->toArray();
                
                $warehouseStats[$warehouse->name] = [
                    'total_parts' => $uniqueSpareParts,
                    'total_quantity' => $totalQuantity,
                    'types' => $sparePartTypes,
                ];
            }
        }

        return [
            'summary' => [
                'إجمالي عمليات الصرف' => $issues->count(),
                'إجمالي الكمية' => $issues->sum('qty'),
                'عدد المستودعات' => $warehouseIds->count(),
                'warehouses' => $warehouseStats,
            ],
            'columns' => ['رقم الصرف', 'قطعة الغيار', 'المستودع', 'الكمية', 'تاريخ الصرف', 'الحالة'],
            'data' => $issues->map(function ($issue) {
                return [
                    $issue->id ?? '',
                    $issue->sparePart->name ?? '',
                    $issue->warehouse->name ?? '',
                    $issue->qty ?? 0,
                    $issue->issue_date?->format('Y-m-d') ?? '',
                    $this->translateSparePartStatus($issue->status ?? ''),
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate spare part status from English to Arabic
     */
    protected function translateSparePartStatus(string $status): string
    {
        return match ($status) {
            'available' => 'متوفرة',
            'issued' => 'مصروفة',
            default => $status,
        };
    }

    /**
     * Get drivers data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getDriversData(array $filters): array
    {
        $query = Driver::with(['agency', 'driverLicense']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (drivers)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            $query->whereIn('agency_id', $agencies);
        } else {
            \Log::info('❌ Agencies filter not applied (drivers)', [
                'agencies_exists' => isset($filters['agencies']),
                'agencies' => $filters['agencies'] ?? 'not set',
                'agencies_type' => gettype($filters['agencies'] ?? null),
                'is_array' => is_array($filters['agencies'] ?? null),
            ]);
        }

        // Filter by specific drivers - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['drivers']) && is_array($filters['drivers']) && !empty($filters['drivers']) && ($filters['driver_filter'] ?? 'all') === 'specific') {
            $drivers = array_filter($filters['drivers'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($drivers)) {
                $query->whereIn('id', $drivers);
            }
        }

        // Filter by status (is_active) - تطبق مع باقي الفلاتر (AND)
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $isActive = $filters['is_active'] === '1' || $filters['is_active'] === true || $filters['is_active'] === 1;
            \Log::info('✅ Applying status filter (drivers)', [
                'is_active' => $filters['is_active'],
                'converted_to' => $isActive,
            ]);
            $query->where('is_active', $isActive);
        } else {
            \Log::info('❌ Status filter not applied (drivers)', [
                'is_active_exists' => isset($filters['is_active']),
                'is_active' => $filters['is_active'] ?? 'not set',
            ]);
        }

        // Filter by license expiration date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['license_expires_at_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['license_expires_at_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid license_expires_at_from filter provided', ['date' => $filters['license_expires_at_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by license expiration date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['license_expires_at_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['license_expires_at_to']);
            if (!$dateTo) {
                \Log::warning('Invalid license_expires_at_to filter provided', ['date' => $filters['license_expires_at_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid license expiration date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $query->whereHas('driverLicense', function ($q) use ($dateFrom, $dateTo) {
                $q->whereNotNull('expires_at');
                
                if ($dateFrom) {
                    $q->whereDate('expires_at', '>=', $dateFrom->format('Y-m-d'));
                }
                
                if ($dateTo) {
                    $q->whereDate('expires_at', '<=', $dateTo->format('Y-m-d'));
                }
            });
        }

        // Filter by general date_from and date_to on created_at - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply general date filters on created_at
        if ($hasGeneralDateFilter) {
            $query->whereNotNull('created_at');
            if ($generalDateFrom) {
                $query->where('created_at', '>=', $generalDateFrom->startOfDay());
            }
            if ($generalDateTo) {
                $query->where('created_at', '<=', $generalDateTo->endOfDay());
            }
        }

        $drivers = $query->get();

        return [
            'summary' => [
                'إجمالي السائقين' => $drivers->count(),
                'السائقين النشطين' => $drivers->where('is_active', true)->count(),
                'السائقين غير النشطين' => $drivers->where('is_active', false)->count(),
            ],
            'columns' => ['رقم السائق', 'الاسم الكامل', 'الرتبة', 'الرقم العسكري', 'الرقم الوطني', 'الجهة', 'الهاتف', 'الحالة'],
            'data' => $drivers->map(function ($driver) {
                return [
                    $driver->id ?? '',
                    $driver->full_name ?? '',
                    $driver->rank ?? '',
                    $driver->military_no ?? '',
                    $driver->national_no ?? '',
                    $driver->agency->agency_name ?? '',
                    $driver->phone ?? '',
                    $driver->is_active ? 'نشط' : 'غير نشط',
                ];
            })->toArray(),
        ];
    }

    /**
     * Get assigned vehicles data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getAssignedVehiclesData(array $filters): array
    {
        $query = DriverAssignment::with(['vehicle', 'driver', 'vehicle.agency']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['agencies']) && is_array($filters['agencies'])) {
            $agencies = array_filter($filters['agencies'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($agencies)) {
                $query->whereHas('vehicle', function ($q) use ($agencies) {
                    $q->whereIn('agency_id', $agencies);
                });
            }
        }

        // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $query->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $query->whereIn('vehicle_id', $vehicles);
            }
        }

        // Filter by specific drivers - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['drivers']) && is_array($filters['drivers']) && !empty($filters['drivers']) && ($filters['driver_filter'] ?? 'all') === 'specific') {
            $drivers = array_filter($filters['drivers'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($drivers)) {
                $query->whereIn('driver_id', $drivers);
            }
        }

        // Filter by assignment date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['assignment_date_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['assignment_date_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid assignment_date_from filter provided', ['date' => $filters['assignment_date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by assignment date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['assignment_date_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['assignment_date_to']);
            if (!$dateTo) {
                \Log::warning('Invalid assignment_date_to filter provided', ['date' => $filters['assignment_date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid assignment date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $query->whereNotNull('assignment_date');
            
            if ($dateFrom) {
                $query->whereDate('assignment_date', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $query->whereDate('assignment_date', '<=', $dateTo->format('Y-m-d'));
            }
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $assignments = $query->get();

        return [
            'summary' => [
                'إجمالي التكليفات' => $assignments->count(),
                'مكلف' => $assignments->where('status', 'assigned')->count(),
                'مكتمل' => $assignments->where('status', 'completed')->count(),
                'ملغي' => $assignments->where('status', 'cancelled')->count(),
            ],
            'columns' => ['رقم التكليف', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'اسم السائق', 'الرتبة', 'رقم التصريح', 'الوجهة', 'تاريخ التكليف', 'الحالة'],
            'data' => $assignments->map(function ($assignment) {
                return [
                    $assignment->id ?? '',
                    $assignment->vehicle_id ?? '',
                    $assignment->vehicle?->military_no ?? '',
                    $assignment->vehicle?->vehicle_type ?? '',
                    $assignment->vehicle?->agency?->agency_name ?? '',
                    $assignment->driver?->full_name ?? '',
                    $assignment->driver?->rank ?? '',
                    $assignment->permit_no ?? '',
                    $assignment->destination ?? '',
                    $assignment->assignment_date?->format('Y-m-d') ?? '',
                    $this->translateAssignmentStatus($assignment->status ?? ''),
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate assignment status from English to Arabic
     */
    protected function translateAssignmentStatus(string $status): string
    {
        return match ($status) {
            'assigned' => 'مكلف',
            'completed' => 'مكتمل',
            'cancelled' => 'ملغي',
            'unassigned' => 'غير مكلف',
            default => $status,
        };
    }

    /**
     * Get accidents data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getAccidentsData(array $filters): array
    {
        $query = Accident::with(['accidentRelation.vehicle.agency', 'accidentRelation.driver', 'agency']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (accidents)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            $query->whereHas('accidentRelation.vehicle', function ($q) use ($agencies) {
                $q->whereIn('agency_id', $agencies);
            });
        }

        // Filter by vehicle types (through accident_relations) - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $query->whereHas('accidentRelation.vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles (through accident_relations) - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $query->whereHas('accidentRelation', function ($q) use ($vehicles) {
                    $q->whereIn('vehicle_id', $vehicles);
                });
            }
        }

        // Filter by specific drivers (through accident_relations) - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['drivers']) && is_array($filters['drivers']) && !empty($filters['drivers']) && ($filters['driver_filter'] ?? 'all') === 'specific') {
            $drivers = array_filter($filters['drivers'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($drivers)) {
                $query->whereHas('accidentRelation', function ($q) use ($drivers) {
                    $q->whereIn('driver_id', $drivers);
                });
            }
        }

        // Filter by accident date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering - if dates are provided, they must be valid
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['accident_date_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['accident_date_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid accident_date_from filter provided', ['date' => $filters['accident_date_from']]);
                // Return empty result if date filter is invalid
                return [
                    'summary' => [
                        'إجمالي الحوادث' => 0,
                        'بسيط' => 0,
                        'متوسط' => 0,
                        'شديد' => 0,
                        'مميت' => 0,
                        'إجمالي الإصابات' => 0,
                    ],
                    'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['accident_date_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['accident_date_to']);
            if (!$dateTo) {
                \Log::warning('Invalid accident_date_to filter provided', ['date' => $filters['accident_date_to']]);
                // Return empty result if date filter is invalid
                return [
                    'summary' => [
                        'إجمالي الحوادث' => 0,
                        'بسيط' => 0,
                        'متوسط' => 0,
                        'شديد' => 0,
                        'مميت' => 0,
                        'إجمالي الإصابات' => 0,
                    ],
                    'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                    'data' => [],
                ];
            }
        }

        // Validate date range - date_from should not be after date_to
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid accident date range: date_from is after date_to', [
                'date_from' => $dateFrom->format('Y-m-d'),
                'date_to' => $dateTo->format('Y-m-d'),
            ]);
            // Return empty result for invalid date range
            return [
                'summary' => [
                    'إجمالي الحوادث' => 0,
                    'بسيط' => 0,
                    'متوسط' => 0,
                    'شديد' => 0,
                    'مميت' => 0,
                    'إجمالي الإصابات' => 0,
                ],
                'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            // Exclude NULL dates when date filters are applied
            $query->whereNotNull('accident_date');
            
            if ($dateFrom) {
                $query->whereDate('accident_date', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $query->whereDate('accident_date', '<=', $dateTo->format('Y-m-d'));
            }
            
            \Log::info('Accident date filters applied', [
                'date_from' => $dateFrom ? $dateFrom->format('Y-m-d') : null,
                'date_to' => $dateTo ? $dateTo->format('Y-m-d') : null,
            ]);
        }

        // Filter by general date_from and date_to on accident_date - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => [
                        'إجمالي الحوادث' => 0,
                        'بسيط' => 0,
                        'متوسط' => 0,
                        'شديد' => 0,
                        'مميت' => 0,
                        'إجمالي الإصابات' => 0,
                    ],
                    'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => [
                        'إجمالي الحوادث' => 0,
                        'بسيط' => 0,
                        'متوسط' => 0,
                        'شديد' => 0,
                        'مميت' => 0,
                        'إجمالي الإصابات' => 0,
                    ],
                    'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => [
                    'إجمالي الحوادث' => 0,
                    'بسيط' => 0,
                    'متوسط' => 0,
                    'شديد' => 0,
                    'مميت' => 0,
                    'إجمالي الإصابات' => 0,
                ],
                'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
                'data' => [],
            ];
        }

        // Apply general date filters on accident_date
        if ($hasGeneralDateFilter) {
            \Log::info('✅ Applying general date filter on accident_date (accidents)', [
                'date_from' => $generalDateFrom ? $generalDateFrom->format('Y-m-d') : null,
                'date_to' => $generalDateTo ? $generalDateTo->format('Y-m-d') : null,
            ]);
            $query->whereNotNull('accident_date');
            if ($generalDateFrom) {
                $query->whereDate('accident_date', '>=', $generalDateFrom->format('Y-m-d'));
            }
            if ($generalDateTo) {
                $query->whereDate('accident_date', '<=', $generalDateTo->format('Y-m-d'));
            }
        } else {
            \Log::info('❌ General date filter not applied (accidents)', [
                'date_from_exists' => isset($filters['date_from']),
                'date_from' => $filters['date_from'] ?? 'not set',
                'date_to_exists' => isset($filters['date_to']),
                'date_to' => $filters['date_to'] ?? 'not set',
            ]);
        }

        // Filter by severity - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        // Filter by accident type - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['accident_type'])) {
            $query->where('accident_type', $filters['accident_type']);
        }

        $accidents = $query->get();

        // Calculate summary statistics
        $severityCounts = $accidents->groupBy('severity')->map->count();
        
        return [
            'summary' => [
                'إجمالي الحوادث' => $accidents->count(),
                'بسيط' => $severityCounts->get('MINOR', 0),
                'متوسط' => $severityCounts->get('MODERATE', 0),
                'شديد' => $severityCounts->get('SEVERE', 0),
                'مميت' => $severityCounts->get('FATAL', 0),
                'إجمالي الإصابات' => $accidents->sum('casualties_count'),
            ],
            'columns' => ['رقم الحادث', 'تاريخ الحادث', 'مكان الحادث', 'اسم السائق', 'الرقم العسكري', 'المركبة', 'رقم اللوحة', 'الجهة', 'نوع الحادث', 'الشدة', 'عدد الإصابات', 'رقم التقرير الشرطي'],
            'data' => $accidents->map(function ($accident) {
                return [
                    $accident->id ?? '',
                    $accident->accident_date?->format('Y-m-d') ?? '',
                    $accident->accident_place ?? '',
                    $accident->driver_name ?? '',
                    $accident->military_no ?? '',
                    $accident->vehicle ?? '',
                    $accident->license_plate ?? '',
                    $accident->agency?->agency_name ?? '',
                    $accident->accident_type ?? '',
                    $this->translateSeverity($accident->severity ?? ''),
                    $accident->casualties_count ?? 0,
                    $accident->police_report_no ?? '',
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate severity from English to Arabic
     */
    protected function translateSeverity(string $severity): string
    {
        return match ($severity) {
            'MINOR' => 'بسيط',
            'MODERATE' => 'متوسط',
            'SEVERE' => 'شديد',
            'FATAL' => 'مميت',
            default => $severity,
        };
    }

    /**
     * Get scrapped vehicles data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getScrappedVehiclesData(array $filters): array
    {
        $query = VehicleDecommission::with(['vehicle', 'vehicle.agency', 'agency']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (scrapped_vehicles)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            // Filter by decommission's agency_id (primary) OR vehicle's agency_id (fallback)
            $query->where(function ($q) use ($agencies) {
                // Primary: Filter by decommission's agency_id (the "الجهة" field in the table)
                $q->whereIn('agency_id', $agencies)
                // Fallback: Also include if vehicle's agency matches (in case decommission agency is null)
                ->orWhereHas('vehicle', function ($subQ) use ($agencies) {
                    $subQ->whereIn('agency_id', $agencies);
                });
            });
        } else {
            \Log::info('❌ Agencies filter not applied (scrapped_vehicles)', [
                'agencies_exists' => isset($filters['agencies']),
                'agencies' => $filters['agencies'] ?? 'not set',
                'agencies_type' => gettype($filters['agencies'] ?? null),
                'is_array' => is_array($filters['agencies'] ?? null),
            ]);
        }

        // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $query->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $query->whereIn('vehicle_id', $vehicles);
            }
        }

        // Filter by decommission date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['decommission_date_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['decommission_date_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid decommission_date_from filter provided', ['date' => $filters['decommission_date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by decommission date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['decommission_date_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['decommission_date_to']);
            if (!$dateTo) {
                \Log::warning('Invalid decommission_date_to filter provided', ['date' => $filters['decommission_date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid decommission date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $query->whereNotNull('decommission_at');
            
            if ($dateFrom) {
                $query->whereDate('decommission_at', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $query->whereDate('decommission_at', '<=', $dateTo->format('Y-m-d'));
            }
        }

        // Filter by general date_from and date_to on decommission_at - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply general date filters on decommission_at
        if ($hasGeneralDateFilter) {
            \Log::info('✅ Applying general date filter on decommission_at (scrapped_vehicles)', [
                'date_from' => $generalDateFrom ? $generalDateFrom->format('Y-m-d') : null,
                'date_to' => $generalDateTo ? $generalDateTo->format('Y-m-d') : null,
            ]);
            $query->whereNotNull('decommission_at');
            if ($generalDateFrom) {
                $query->whereDate('decommission_at', '>=', $generalDateFrom->format('Y-m-d'));
            }
            if ($generalDateTo) {
                $query->whereDate('decommission_at', '<=', $generalDateTo->format('Y-m-d'));
            }
        } else {
            \Log::info('❌ General date filter not applied (scrapped_vehicles)', [
                'date_from_exists' => isset($filters['date_from']),
                'date_from' => $filters['date_from'] ?? 'not set',
                'date_to_exists' => isset($filters['date_to']),
                'date_to' => $filters['date_to'] ?? 'not set',
            ]);
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $decommissions = $query->get();

        return [
            'summary' => [
                'إجمالي المركبات المخردة' => $decommissions->count(),
                'قيد الانتظار' => $decommissions->where('status', 'PENDING')->count(),
                'موافق عليه' => $decommissions->where('status', 'APPROVED')->count(),
                'منفذ' => $decommissions->where('status', 'EXECUTED')->count(),
            ],
            'columns' => ['رقم السجل', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'تاريخ الخردة', 'السبب', 'رقم المستند', 'الحالة'],
            'data' => $decommissions->map(function ($decommission) {
                return [
                    $decommission->id ?? '',
                    $decommission->vehicle_id ?? '',
                    $decommission->vehicle?->military_no ?? '',
                    $decommission->vehicle?->vehicle_type ?? '',
                    // Use decommission's agency first, fallback to vehicle's agency
                    $decommission->agency?->agency_name ?? $decommission->vehicle?->agency?->agency_name ?? '',
                    $decommission->decommission_at?->format('Y-m-d') ?? '',
                    $decommission->reason ?? '',
                    $decommission->document_no ?? '',
                    $this->translateDecommissionStatus($decommission->status ?? ''),
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate decommission status from English to Arabic
     */
    protected function translateDecommissionStatus(string $status): string
    {
        return match ($status) {
            'PENDING' => 'قيد الانتظار',
            'APPROVED' => 'موافق عليه',
            'EXECUTED' => 'منفذ',
            default => $status,
        };
    }

    /**
     * Get vehicles to purchase data
     */
    protected function getVehiclesToPurchaseData(array $filters): array
    {
        $query = VehiclePurchaseRequest::with(['agency', 'vehicle_purchase_request_items']);

        // Filter by agency
        if (!empty($filters['agency_id'])) {
            $query->where('requesting_agency_id', $filters['agency_id']);
        }

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $requests = $query->get();

        return [
            'summary' => [
                'total' => $requests->count(),
            ],
            'columns' => ['رقم الطلب', 'رقم طلب الشراء', 'الجهة', 'تاريخ الطلب', 'الحالة', 'عدد العناصر'],
            'data' => $requests->map(function ($request) {
                return [
                    $request->id ?? '',
                    $request->pr_no ?? '',
                    $request->agency->agency_name ?? '',
                    $request->requested_at?->format('Y-m-d') ?? '',
                    $request->status ?? '',
                    $request->vehicle_purchase_request_items->count(),
                ];
            })->toArray(),
        ];
    }

    /**
     * Get received vehicles data
     * جميع الفلاتر تطبق معاً (AND logic) - يجب أن تطابق السجل جميع الشروط
     */
    protected function getReceivedVehiclesData(array $filters): array
    {
        $query = VehicleAcquisition::with(['vehicle', 'vehicle.agency']);

        // Filter by agencies - تطبق مع باقي الفلاتر (AND)
        $hasAgenciesFilter = false;
        $agencies = [];

        if (isset($filters['agencies'])) {
            if (is_array($filters['agencies'])) {
                $agencies = array_values(array_filter($filters['agencies'], function($value) {
                    return !empty($value) && $value !== null && $value !== '';
                }));
                $hasAgenciesFilter = count($agencies) > 0;
            } elseif (!empty($filters['agencies'])) {
                $agencies = [$filters['agencies']];
                $hasAgenciesFilter = true;
            }
        }

        if ($hasAgenciesFilter) {
            \Log::info('✅ Applying agencies filter (received_vehicles)', [
                'agencies' => $agencies,
                'count' => count($agencies),
            ]);

            $query->whereHas('vehicle', function ($q) use ($agencies) {
                $q->whereIn('agency_id', $agencies);
            });
        }

        // Filter by vehicle types - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicle_types']) && is_array($filters['vehicle_types'])) {
            $vehicleTypes = array_filter($filters['vehicle_types'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicleTypes)) {
                $query->whereHas('vehicle', function ($q) use ($vehicleTypes) {
                    $q->whereIn('vehicle_type', $vehicleTypes);
                });
            }
        }

        // Filter by specific vehicles - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['vehicles']) && is_array($filters['vehicles']) && !empty($filters['vehicles']) && ($filters['vehicle_filter'] ?? 'all') === 'specific') {
            $vehicles = array_filter($filters['vehicles'], function($value) {
                return !empty($value) && $value !== null && $value !== '';
            });
            
            if (!empty($vehicles)) {
                $query->whereIn('vehicle_id', $vehicles);
            }
        }

        // Filter by acquired date from - تطبق مع باقي الفلاتر (AND)
        // Strictly enforce date filtering
        $dateFrom = null;
        $dateTo = null;
        $hasDateFilter = false;
        
        if (!empty($filters['acquired_date_from'])) {
            $hasDateFilter = true;
            $dateFrom = $this->parseDateToCarbon($filters['acquired_date_from']);
            if (!$dateFrom) {
                \Log::warning('Invalid acquired_date_from filter provided', ['date' => $filters['acquired_date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Filter by acquired date to - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['acquired_date_to'])) {
            $hasDateFilter = true;
            $dateTo = $this->parseDateToCarbon($filters['acquired_date_to']);
            if (!$dateTo) {
                \Log::warning('Invalid acquired_date_to filter provided', ['date' => $filters['acquired_date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate date range
        if ($dateFrom && $dateTo && $dateFrom->gt($dateTo)) {
            \Log::warning('Invalid acquired date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply date filters - exclude NULL dates when date filters are applied
        if ($hasDateFilter) {
            $query->whereNotNull('acquired_at');
            
            if ($dateFrom) {
                $query->whereDate('acquired_at', '>=', $dateFrom->format('Y-m-d'));
            }
            
            if ($dateTo) {
                $query->whereDate('acquired_at', '<=', $dateTo->format('Y-m-d'));
            }
        }

        // Filter by general date_from and date_to on acquired_at - تطبق مع باقي الفلاتر (AND)
        $generalDateFrom = null;
        $generalDateTo = null;
        $hasGeneralDateFilter = false;
        
        if (!empty($filters['date_from'])) {
            $hasGeneralDateFilter = true;
            $generalDateFrom = $this->parseDateToCarbon($filters['date_from']);
            if (!$generalDateFrom) {
                \Log::warning('Invalid date_from filter provided', ['date' => $filters['date_from']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        if (!empty($filters['date_to'])) {
            $hasGeneralDateFilter = true;
            $generalDateTo = $this->parseDateToCarbon($filters['date_to']);
            if (!$generalDateTo) {
                \Log::warning('Invalid date_to filter provided', ['date' => $filters['date_to']]);
                return [
                    'summary' => ['total' => 0],
                    'columns' => [],
                    'data' => [],
                ];
            }
        }

        // Validate general date range
        if ($generalDateFrom && $generalDateTo && $generalDateFrom->gt($generalDateTo)) {
            \Log::warning('Invalid general date range: date_from is after date_to');
            return [
                'summary' => ['total' => 0],
                'columns' => [],
                'data' => [],
            ];
        }

        // Apply general date filters on acquired_at
        if ($hasGeneralDateFilter) {
            $query->whereNotNull('acquired_at');
            if ($generalDateFrom) {
                $query->where('acquired_at', '>=', $generalDateFrom->startOfDay());
            }
            if ($generalDateTo) {
                $query->where('acquired_at', '<=', $generalDateTo->endOfDay());
            }
        }

        // Filter by acquisition type - تطبق مع باقي الفلاتر (AND)
        if (!empty($filters['acquisition_type'])) {
            $query->where('acquisition_type', $filters['acquisition_type']);
        }

        $acquisitions = $query->get();

        return [
            'summary' => [
                'إجمالي المركبات المستلمة' => $acquisitions->count(),
                'شراء' => $acquisitions->where('acquisition_type', 'PURCHASE')->count(),
                'نقل داخلي' => $acquisitions->where('acquisition_type', 'TRANSFER_IN')->count(),
                'تبرع' => $acquisitions->where('acquisition_type', 'DONATION')->count(),
            ],
            'columns' => ['رقم السجل', 'رقم المركبة', 'الرقم العسكري', 'نوع المركبة', 'الجهة', 'تاريخ الاستلام', 'نوع الاستلام', 'رقم المستند'],
            'data' => $acquisitions->map(function ($acquisition) {
                return [
                    $acquisition->id ?? '',
                    $acquisition->vehicle_id ?? '',
                    $acquisition->vehicle?->military_no ?? '',
                    $acquisition->vehicle?->vehicle_type ?? '',
                    $acquisition->vehicle?->agency?->agency_name ?? '',
                    $acquisition->acquired_at?->format('Y-m-d') ?? '',
                    $this->translateAcquisitionType($acquisition->acquisition_type ?? ''),
                    $acquisition->document_no ?? '',
                ];
            })->toArray(),
        ];
    }

    /**
     * Translate acquisition type from English to Arabic
     */
    protected function translateAcquisitionType(string $type): string
    {
        return match ($type) {
            'PURCHASE' => 'شراء',
            'TRANSFER_IN' => 'نقل داخلي',
            'DONATION' => 'تبرع',
            default => $type,
        };
    }
}
