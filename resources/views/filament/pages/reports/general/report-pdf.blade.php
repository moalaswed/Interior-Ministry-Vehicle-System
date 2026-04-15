<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <title>{{ $report->title }}</title>
    <style>
        @page {
            margin: 15mm;
            size: A4 landscape;
        }

        @font-face {
            font-family: 'Amiri';
            font-style: normal;
            font-weight: normal;
            src: url('{{ storage_path('fonts/Amiri-Regular.ttf') }}') format('truetype');
        }

        @font-face {
            font-family: 'Amiri';
            font-style: normal;
            font-weight: bold;
            src: url('{{ storage_path('fonts/Amiri-Bold.ttf') }}') format('truetype');
        }
        
        * {
            font-family: 'Amiri', 'dejavu sans', sans-serif;
            unicode-bidi: embed;
        }
        
        body {
            direction: rtl;
            text-align: right;
            font-size: 12px;
            margin: 0;
            padding: 0;
            unicode-bidi: embed;
        }
        
        .document-header {
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #000;
        }
        
        .header-content {
            text-align: center;
            margin-bottom: 15px;
        }
        
        .ministry-info {
            font-size: 14px;
            font-weight: bold;
            line-height: 2;
            margin: 0;
            padding: 0;
        }
        
        .ministry-info-line {
            margin: 0;
            padding: 0;
            display: block;
        }
        
        .report-info {
            text-align: right;
            font-size: 11px;
            margin-top: 15px;
        }
        
        .report-info-left {
            text-align: right;
        }
        
        .report-info-right {
            display: none;
        }
        
        .report-info-row {
            margin: 2px 0;
            line-height: 1.5;
        }
        
        .report-info-row strong {
            font-weight: bold;
        }
        
        .header-logo {
            position: absolute;
            top: 0;
            left: 0;
            width: 120px;
        }
        
        .logo {
            max-width: 120px;
            height: auto;
        }
        
        .report-title {
            text-align: center;
            margin: 25px 0;
            padding: 15px 0;
            border-bottom: 2px solid #000;
            border-top: 2px solid #000;
            direction: rtl;
        }
        
        .report-title h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            text-decoration: underline;
            direction: rtl;
            unicode-bidi: embed;
        }
        
        .info-section {
            direction: rtl;
            text-align: right;
        }
        
        .info-text {
            margin-bottom: 15px;
            line-height: 1.8;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        
        .info-label {
            font-weight: bold;
            display: inline-block;
            min-width: 150px;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
            margin-left: 10px;
        }
        
        .info-value {
            display: inline-block;
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        
        .data-section {
            margin-top: 30px;
        }
        
        .data-section {
            direction: rtl;
            text-align: right;
        }
        
        .data-section h2 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 1px solid #333;
            padding-bottom: 8px;
            direction: rtl;
            text-align: right;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            direction: rtl;
        }
        
        .signature-left {
            text-align: right;
            direction: rtl;
        }
        
        .signature-right {
            direction: rtl;
        }
        
        .signature-label {
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .signature-name {
            font-size: 12px;
            font-weight: bold;
            margin-top: 40px;
        }
        
        .signature-right {
            width: 150px;
            height: 100px;
            border: 1px dashed #999;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #666;
        }
        
        /* RTL Table Styles */
        table {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        
        table thead {
            direction: rtl;
        }
        
        table tbody {
            direction: rtl;
        }
        
        table th {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        
        table td {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
        }
        
        .report-table-section {
            direction: rtl;
            text-align: right;
        }
        
        .report-table-section table {
            direction: rtl;
            border-collapse: collapse;
            width: 100%;
        }
        
        .report-table-section table th,
        .report-table-section table td {
            direction: rtl;
            text-align: right;
            unicode-bidi: embed;
            padding: 8px 10px;
        }
    </style>
</head>
<body>
    <!-- Document Header -->
    <div class="document-header">
        @if($logoPath)
        <div class="header-logo">
            <img src="{{ $logoPath }}" alt="Logo" class="logo">
        </div>
        @endif
        
        <div class="header-content">
            <div class="ministry-info">
                <span class="ministry-info-line">{{ $labels['libya'] ?? 'دولة ليبيا' }}</span>
                <span class="ministry-info-line">{{ $labels['ministry'] ?? 'وزارة الداخلية' }}</span>
                <span class="ministry-info-line">{{ $labels['administration'] ?? 'الإدارة العامة لشؤون الآليات' }}</span>
            </div>
        </div>
        
        <div class="report-info">
            <div class="report-info-left">
                <div class="report-info-row">
                    <strong>{{ $labels['time'] ?? 'الوقت' }}</strong> {{ $currentTime }}
                </div>
                <div class="report-info-row">
                    <strong>{{ $labels['date'] ?? 'التاريخ' }}</strong> {{ $currentDate }}
                </div>
            </div>
            <div class="report-info-right">
                <!-- Space for additional info if needed -->
            </div>
        </div>
    </div>

    <!-- Report Title -->
    <div class="report-title">
        <h1>{{ $title ?? $report->title }}</h1>
    </div>

    <div class="info-section">
        <div class="info-text">
            <span class="info-value">{{ $typeLabel }}</span>
            <span class="info-label">:{{ $labels['reportType'] ?? 'نوع التقرير' }}</span>
        </div>
        <div class="info-text">
            <span class="info-value">{{ $title ?? $report->title }}</span>
            <span class="info-label">:{{ $labels['title'] ?? 'العنوان' }}</span>
        </div>
        @if($description ?? $report->description)
        <div class="info-text">
            <span class="info-value">{{ $description ?? $report->description }}</span>
            <span class="info-label">:{{ $labels['description'] ?? 'الوصف' }}</span>
        </div>
        @endif
        <div class="info-text">
            <span class="info-value">{{ $creatorName ?? ($report->creator->name ?? 'غير محدد') }}</span>
            <span class="info-label">:{{ $labels['createdBy'] ?? 'أنشأ بواسطة' }}</span>
        </div>
    </div>

    @if(isset($reportData) && is_array($reportData))
    <div class="data-section" style="margin-top: 40px;">
        <h2>{{ $labels['reportResults'] ?? 'نتائج التقرير' }}</h2>
        
        @if(isset($reportData['summary']) && is_array($reportData['summary']))
        <div class="summary-section" style="margin-bottom: 20px;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px;">{{ $labels['summary'] ?? 'ملخص' }}</h3>
            <div class="info-section">
                @foreach($reportData['summary'] as $key => $value)
                    @if(!is_array($value))
                    <div class="info-text">
                        <span class="info-value">{{ $value ?? 0 }}</span>
                        <span class="info-label">:{{ $arabic->utf8Glyphs($key) }}</span>
                    </div>
                    @elseif($key === 'by_status' && is_array($value))
                    @foreach($value as $status => $count)
                    @php
                        $statusMap = [
                            'OPEN' => 'مفتوح',
                            'IN_PROGRESS' => 'قيد التنفيذ',
                            'CLOSED' => 'مغلق',
                            'CANCELLED' => 'ملغي',
                        ];
                        $statusLabel = $statusMap[$status] ?? $status;
                    @endphp
                    <div class="info-text">
                        <span class="info-value">{{ $count ?? 0 }}</span>
                        <span class="info-label">:{{ $arabic->utf8Glyphs($statusLabel) }}</span>
                    </div>
                    @endforeach
                    @elseif($key === 'warehouses' && is_array($value))
                    <div style="margin-top: 10px; margin-bottom: 10px;">
                        <strong style="font-size: 13px;">{{ $arabic->utf8Glyphs('تفاصيل المستودعات') }}:</strong>
                        @foreach($value as $warehouseName => $warehouseData)
                        <div style="margin-top: 8px; padding-right: 15px; border-right: 2px solid #ddd;">
                            <div style="font-weight: bold; margin-bottom: 5px;">{{ $arabic->utf8Glyphs($warehouseName) }}</div>
                            <div style="padding-right: 10px; font-size: 11px;">
                                <div>{{ $arabic->utf8Glyphs('عدد قطع الغيار') }}: {{ $warehouseData['total_parts'] ?? 0 }}</div>
                                <div>{{ $arabic->utf8Glyphs('الكمية الإجمالية') }}: {{ number_format($warehouseData['total_quantity'] ?? 0, 2) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        @if(isset($reportData['data']) && is_array($reportData['data']) && count($reportData['data']) > 0)
        <div class="report-table-section">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px; direction: rtl; text-align: right;">{{ $labels['details'] ?? 'التفاصيل' }}</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; direction: rtl; text-align: right;">
                <thead>
                    <tr style="background-color: #f5f5f5; border-bottom: 2px solid #333; direction: rtl;">
                        @if(isset($reportData['columns']) && is_array($reportData['columns']) && count($reportData['columns']) > 0)
                            @php
                                $reversedColumns = array_reverse($reportData['columns'], false);
                            @endphp
                            @foreach($reversedColumns as $column)
                            <th style="padding: 10px; text-align: right; border: 1px solid #ddd; font-weight: bold; direction: rtl; unicode-bidi: embed;">
                                {{ $arabic->utf8Glyphs($column) }}
                            </th>
                            @endforeach
                        @elseif(isset($reportData['data'][0]) && is_array($reportData['data'][0]))
                            @for($i = count($reportData['data'][0]) - 1; $i >= 0; $i--)
                            <th style="padding: 10px; text-align: right; border: 1px solid #ddd; font-weight: bold; direction: rtl; unicode-bidi: embed;">
                                {{ $arabic->utf8Glyphs('عمود ' . ($i + 1)) }}
                            </th>
                            @endfor
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['data'] as $row)
                    @if(is_array($row))
                    @php
                        $reversedRow = array_reverse($row, false);
                    @endphp
                    <tr style="border-bottom: 1px solid #ddd; direction: rtl;">
                        @foreach($reversedRow as $cell)
                        <td style="padding: 8px; text-align: right; border: 1px solid #ddd; direction: rtl; unicode-bidi: embed;">
                            {{ $arabic->utf8Glyphs($cell ?? '', 50, false) }}
                        </td>
                        @endforeach
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        @elseif(isset($reportData['summary']) && isset($reportData['summary']['total']) && $reportData['summary']['total'] == 0)
        <div class="info-section" style="margin-top: 20px; padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; border-radius: 4px;">
            <p style="text-align: center; color: #666; font-size: 14px;">
                {{ $arabic->utf8Glyphs('لا توجد بيانات متاحة بناءً على الفلاتر المحددة') }}
            </p>
        </div>
        @endif

        @if(isset($reportData['licensed']) && !empty($reportData['licensed']['data']))
        <div class="report-table-section" style="margin-top: 30px; direction: rtl; text-align: right;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px; direction: rtl; text-align: right;">{{ $arabic->utf8Glyphs('المركبات المرخصة') }}</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; direction: rtl; text-align: right;">
                <thead>
                    <tr style="background-color: #f5f5f5; border-bottom: 2px solid #333; direction: rtl;">
                        @php
                            $reversedLicensedColumns = array_reverse($reportData['licensed']['columns'], false);
                        @endphp
                        @foreach($reversedLicensedColumns as $column)
                        <th style="padding: 10px; text-align: right; border: 1px solid #ddd; font-weight: bold; direction: rtl; unicode-bidi: embed;">
                            {{ $arabic->utf8Glyphs($column) }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['licensed']['data'] as $row)
                    @php
                        $reversedLicensedRow = array_reverse($row, false);
                    @endphp
                    <tr style="border-bottom: 1px solid #ddd; direction: rtl;">
                        @foreach($reversedLicensedRow as $cell)
                        <td style="padding: 8px; text-align: right; border: 1px solid #ddd; direction: rtl; unicode-bidi: embed;">
                            {{ $arabic->utf8Glyphs($cell ?? '', 50, false) }}
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        @if(isset($reportData['insured']) && !empty($reportData['insured']['data']))
        <div class="report-table-section" style="margin-top: 30px; direction: rtl; text-align: right;">
            <h3 style="font-size: 14px; font-weight: bold; margin-bottom: 10px; direction: rtl; text-align: right;">{{ $arabic->utf8Glyphs('المركبات المؤمنة') }}</h3>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; direction: rtl; text-align: right;">
                <thead>
                    <tr style="background-color: #f5f5f5; border-bottom: 2px solid #333; direction: rtl;">
                        @php
                            $reversedInsuredColumns = array_reverse($reportData['insured']['columns'], false);
                        @endphp
                        @foreach($reversedInsuredColumns as $column)
                        <th style="padding: 10px; text-align: right; border: 1px solid #ddd; font-weight: bold; direction: rtl; unicode-bidi: embed;">
                            {{ $arabic->utf8Glyphs($column) }}
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['insured']['data'] as $row)
                    @php
                        $reversedInsuredRow = array_reverse($row, false);
                    @endphp
                    <tr style="border-bottom: 1px solid #ddd; direction: rtl;">
                        @foreach($reversedInsuredRow as $cell)
                        <td style="padding: 8px; text-align: right; border: 1px solid #ddd; direction: rtl; unicode-bidi: embed;">
                            {{ $arabic->utf8Glyphs($cell ?? '', 50, false) }}
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    @endif

    <!-- Footer with Signature Section -->
    <div class="footer">
        <div class="signature-section">
            <div class="signature-left">
                <div class="signature-label">{{ $labels['approved'] ?? 'يعتمد،،' }}</div>
                <div class="signature-name">{{ $labels['directorTitle'] ?? 'مدير الإدارة العامة لشؤون الآليات' }}</div>
            </div>
            <div class="signature-right">
                {{ $labels['stampPlace'] ?? 'مكان الختم والتوقيع' }}
            </div>
        </div>
    </div>
</body>
</html>

