# دليل استخدام وحدة التقارير 📊

## ✨ ما تم إنجازه

تم بناء **وحدة تقارير احترافية** داخل لوحة تحكم Filament مع المميزات التالية:

### 1️⃣ قائمة فرعية متداخلة (Nested Navigation)
- ✅ عنصر رئيسي واحد في السايدبار باسم **"التقارير"**
- ✅ عند الضغط عليه تظهر قائمة فرعية كاملة من التقارير
- ✅ استخدام **Clusters** (أفضل ممارسة في Filament v3)

### 2️⃣ تقارير رسمية قابلة للطباعة
- ✅ تنسيق **A4** قياسي
- ✅ دعم كامل لـ **RTL** (اللغة العربية)
- ✅ رأس رسمي مع شعار الوزارة
- ✅ تذييل مع مناطق التوقيعات
- ✅ جداول منسقة مع بيانات ديناميكية
- ✅ زر طباعة سريع

### 3️⃣ التقارير المتوفرة
1. **تقرير المركبات** - عرض شامل لجميع المركبات مع إحصائيات
2. **تقرير السائقين** - قائمة السائقين مع معلومات الرخص
3. **تقرير الصيانة** - أوامر الصيانة والتكاليف
4. **تقرير الحركات** - طلبات الحركة وحالاتها
5. **تقرير المركبات حسب الوكالة** - توزيع المركبات على الوكالات

---

## 📂 البنية

```
app/Filament/Clusters/Reports/
├── ReportsCluster.php              # الـ Cluster الرئيسي
├── Pages/
│   ├── VehiclesReport.php          # تقرير المركبات
│   ├── DriversReport.php           # تقرير السائقين
│   ├── MaintenanceReport.php       # تقرير الصيانة
│   ├── MovementReport.php          # تقرير الحركات
│   └── VehiclesByAgencyReport.php  # تقرير المركبات حسب الوكالة
└── README.md                       # التوثيق التقني

resources/views/filament/clusters/reports/
├── layouts/
│   └── print.blade.php            # Layout موحد للطباعة
└── pages/
    ├── vehicles-report.blade.php
    ├── drivers-report.blade.php
    ├── maintenance-report.blade.php
    ├── movement-report.blade.php
    └── vehicles-by-agency-report.blade.php
```

---

## 🚀 كيفية الاستخدام

### الخطوة 1: الوصول للتقارير
1. افتح لوحة التحكم (`/admin`)
2. من السايدبار، ابحث عن **"التقارير"** 📊
3. اضغط على العنصر لتوسيع القائمة الفرعية
4. ستظهر جميع التقارير المتوفرة

### الخطوة 2: عرض التقرير
1. اختر التقرير المطلوب من القائمة الفرعية
2. سيتم عرض التقرير بتنسيق احترافي
3. يحتوي التقرير على:
   - رأس رسمي مع شعار الوزارة
   - معلومات التقرير (التاريخ، الوقت، رقم التقرير)
   - ملخص إحصائي (Summary Box)
   - جدول البيانات المفصل
   - تذييل مع مناطق التوقيعات

### الخطوة 3: الطباعة
1. اضغط على زر **"🖨️ طباعة التقرير"** في الأعلى
   - أو استخدم `Ctrl + P` (Windows) / `Cmd + P` (Mac)
2. اختر:
   - **حفظ كـ PDF** للأرشفة
   - **الطباعة مباشرة** للحصول على نسخة ورقية

---

## 🎨 مميزات التصميم

### 📋 ملخص التقرير (Summary Box)
- إحصائيات سريعة في أعلى كل تقرير
- أرقام كبيرة وملونة لسهولة القراءة
- توزيع البيانات حسب الفئات

### 📊 الجداول
- تصميم احترافي مع ألوان متناسقة
- رأس الجدول بلون أزرق داكن (وزارة الداخلية)
- صفوف متبادلة الألوان لسهولة القراءة
- Badges ملونة لتمثيل الحالات

### 🏷️ Status Badges
- **نشط** (أخضر)
- **غير نشط** (أحمر)
- **تحت الصيانة** (برتقالي)
- **قيد الانتظار** (أزرق)
- **مكتملة** (أخضر)

### 🖨️ تحسينات الطباعة
- إخفاء العناصر غير الضرورية عند الطباعة
- تحسين الهوامش لصفحة A4
- منع تقسيم الجداول عبر الصفحات
- جودة عالية للطباعة

---

## 🔧 إضافة تقرير جديد

إذا أردت إضافة تقرير جديد، اتبع الخطوات التالية:

### الطريقة 1: استخدام Artisan Command
```bash
php artisan make:filament-page YourReport --panel=admin --cluster=Reports
```

### الطريقة 2: إنشاء يدوي

#### 1. إنشاء Page Class
```php
<?php
// app/Filament/Clusters/Reports/Pages/YourReport.php

namespace App\Filament\Clusters\Reports\Pages;

use App\Filament\Clusters\Reports\ReportsCluster;
use Filament\Pages\Page;

class YourReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document';
    protected static string $view = 'filament.clusters.reports.pages.your-report';
    protected static ?string $navigationLabel = 'تقريرك الجديد';
    protected static ?string $title = 'تقريرك الجديد';
    protected static ?string $cluster = ReportsCluster::class;
    protected static ?int $navigationSort = 6;
    
    public function getViewData(): array
    {
        return [
            'data' => YourModel::all(),
            'reportDate' => now()->format('Y-m-d'),
            'reportTime' => now()->format('H:i'),
        ];
    }
}
```

#### 2. إنشاء Blade View
```blade
{{-- resources/views/filament/clusters/reports/pages/your-report.blade.php --}}

<x-filament-panels::page>
    @php
        $data = $this->getViewData();
    @endphp
    
    @extends('filament.clusters.reports.layouts.print', [
        'title' => 'تقريرك الجديد',
        'reportDate' => $data['reportDate'],
        'reportTime' => $data['reportTime'],
    ])
    
    @section('content')
        <!-- ملخص التقرير -->
        <div class="summary-box">
            <div class="summary-title">ملخص التقرير</div>
            <div class="summary-content">
                <div class="summary-item">
                    <span class="summary-item-label">إجمالي السجلات:</span>
                    <span class="summary-item-value">{{ $data['data']->count() }}</span>
                </div>
            </div>
        </div>
        
        <!-- جدول البيانات -->
        <table class="report-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العمود 1</th>
                    <th>العمود 2</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['data'] as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->field1 }}</td>
                        <td>{{ $item->field2 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endsection
</x-filament-panels::page>
```

---

## 🎯 أمثلة CSS جاهزة

### Status Badge
```html
<span class="status-badge status-active">نشط</span>
<span class="status-badge status-inactive">غير نشط</span>
<span class="status-badge status-maintenance">تحت الصيانة</span>
```

### Summary Box
```html
<div class="summary-box">
    <div class="summary-title">ملخص التقرير</div>
    <div class="summary-content">
        <div class="summary-item">
            <span class="summary-item-label">العنوان:</span>
            <span class="summary-item-value">100</span>
        </div>
    </div>
</div>
```

### Report Table
```html
<table class="report-table">
    <thead>
        <tr>
            <th>العمود 1</th>
            <th>العمود 2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>بيانات 1</td>
            <td>بيانات 2</td>
        </tr>
    </tbody>
</table>
```

---

## 📝 ملاحظات مهمة

### الأداء
- ✅ استخدم `with()` للـ Eager Loading وتحسين الأداء
- ✅ أضف Pagination للتقارير الكبيرة
- ✅ استخدم Caching إذا لزم الأمر

### الأمان
- ✅ صلاحيات المستخدم تُدار عبر Filament Policies
- ✅ التحقق من البيانات تلقائياً عبر Eloquent
- ✅ حماية من SQL Injection

### الطباعة
- ✅ تأكد من اختبار الطباعة قبل النشر
- ✅ استخدم "حفظ كـ PDF" للأرشفة الرقمية
- ✅ تأكد من وضوح الشعار والنصوص

---

## 🎉 الخلاصة

تم بناء وحدة تقارير احترافية ومتكاملة تتضمن:
- ✅ قائمة فرعية منظمة باستخدام Clusters
- ✅ 5 تقارير جاهزة للاستخدام
- ✅ تصميم احترافي قابل للطباعة (A4, RTL)
- ✅ سهولة إضافة تقارير جديدة
- ✅ توثيق شامل

الوحدة جاهزة للاستخدام الفوري! 🚀

---

## 📞 الدعم

للأسئلة أو المساعدة، راجع:
- `app/Filament/Clusters/Reports/README.md` (التوثيق التقني)
- [Filament Documentation](https://filamentphp.com/docs)
- [Filament Clusters Guide](https://filamentphp.com/docs/3.x/panels/clusters)

