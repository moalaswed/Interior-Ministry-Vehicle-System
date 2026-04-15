<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromArray, WithHeadings
{
    protected $report;

    public function __construct(Report $report)
    {
        $this->report = $report;
    }

    public function array(): array
    {
        $data = [
            ['نوع التقرير', Report::TYPES[$this->report->type] ?? $this->report->type],
            ['العنوان', $this->report->title],
            ['الوصف', $this->report->description ?? ''],
            ['الحالة', $this->report->status === 'draft' ? 'مسودة' : ($this->report->status === 'completed' ? 'مكتمل' : 'مؤرشف')],
            ['تاريخ الإنشاء', $this->report->created_at->format('Y-m-d H:i')],
            ['أنشأ بواسطة', $this->report->creator->name ?? 'غير محدد'],
            [''],
            ['بيانات التقرير', ''],
        ];

        // Add report data if exists
        if ($this->report->data && is_array($this->report->data)) {
            foreach ($this->report->data as $key => $value) {
                if (is_array($value)) {
                    $data[] = [$key, implode(', ', $value)];
                } else {
                    $data[] = [$key, $value ?? ''];
                }
            }
        }

        return $data;
    }

    public function headings(): array
    {
        return [];
    }
}
