# 📊 بنية وحدة التقارير - Reports Module Structure

## 🌳 شجرة الملفات

```
FilamentTest/
│
├── app/
│   ├── Filament/
│   │   └── Clusters/
│   │       └── Reports/                          🗂️ مجلد الـ Cluster الرئيسي
│   │           ├── ReportsCluster.php            📌 الـ Cluster الرئيسي (النقطة المركزية)
│   │           ├── README.md                     📖 التوثيق التقني
│   │           └── Pages/                        📄 صفحات التقارير
│   │               ├── VehiclesReport.php        🚗 تقرير المركبات
│   │               ├── DriversReport.php         👤 تقرير السائقين
│   │               ├── MaintenanceReport.php     🔧 تقرير الصيانة
│   │               ├── MovementReport.php        🚚 تقرير الحركات
│   │               └── VehiclesByAgencyReport.php 🏢 تقرير المركبات حسب الوكالة
│   │
│   └── Providers/
│       └── Filament/
│           └── AdminPanelProvider.php            ⚙️ تم تحديثه لاكتشاف الـ Clusters
│
├── resources/
│   └── views/
│       └── filament/
│           └── clusters/
│               └── reports/                      🎨 قوالب العرض
│                   ├── layouts/
│                   │   └── print.blade.php       📄 Layout موحد للطباعة (A4, RTL)
│                   └── pages/
│                       ├── vehicles-report.blade.php
│                       ├── drivers-report.blade.php
│                       ├── maintenance-report.blade.php
│                       ├── movement-report.blade.php
│                       └── vehicles-by-agency-report.blade.php
│
└── REPORTS_MODULE_GUIDE.md                       📘 دليل الاستخدام (هذا الملف)
```

---

## 🔗 كيف تعمل البنية؟

### 1️⃣ ReportsCluster (المركز)
```php
App\Filament\Clusters\Reports\ReportsCluster
```
- **الدور**: يجمع جميع التقارير تحت عنصر واحد في السايدبار
- **المخرج**: قائمة فرعية قابلة للتوسع
- **الإعدادات**:
  - التسمية: "التقارير"
  - الأيقونة: 📊 `heroicon-o-document-chart-bar`
  - المجموعة: "التقارير"

### 2️⃣ Pages (الصفحات)
كل صفحة تقرير:
- **ترتبط بـ**: `ReportsCluster` عبر `protected static ?string $cluster`
- **تحتوي على**: دالة `getViewData()` لجلب البيانات
- **تعرض**: Blade view مخصص

### 3️⃣ Views (القوالب)
- **Layout موحد**: `print.blade.php` يوفر التنسيق الأساسي
- **صفحات مخصصة**: كل تقرير له view خاص يمتد من Layout
- **التنسيق**: A4, RTL, طباعة احترافية

### 4️⃣ AdminPanelProvider
```php
->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
```
- **الدور**: يكتشف تلقائياً جميع الـ Clusters
- **النتيجة**: ظهور "التقارير" في السايدبار مع القائمة الفرعية

---

## 📱 تدفق البيانات (Data Flow)

```
المستخدم
    ↓
[يضغط على "التقارير" في السايدبار]
    ↓
ReportsCluster يعرض القائمة الفرعية
    ↓
[يختار تقرير محدد (مثل: تقرير المركبات)]
    ↓
VehiclesReport::getViewData()
    ↓
جلب البيانات من Database (Eloquent)
    ↓
vehicles-report.blade.php
    ↓
يمتد من print.blade.php (Layout)
    ↓
عرض التقرير بتنسيق A4, RTL
    ↓
[المستخدم يضغط "طباعة"]
    ↓
window.print() → PDF أو طباعة مباشرة
```

---

## 🎯 Navigation Structure

```
السايدبار (Sidebar)
│
├── 🏠 Dashboard
├── 🚗 المركبات (Navigation Group)
│   ├── المركبات
│   ├── الألوان
│   ├── أنواع المركبات
│   └── ...
│
├── 📊 التقارير (Cluster - قابل للتوسع) ⭐
│   ├── 🚗 تقرير المركبات
│   ├── 👤 تقرير السائقين
│   ├── 🔧 تقرير الصيانة
│   ├── 🚚 تقرير الحركات
│   └── 🏢 تقرير المركبات حسب الوكالة
│
├── 👥 السائقين (Navigation Group)
├── 🔧 الصيانة (Navigation Group)
└── 📁 دلائل (Navigation Group)
```

---

## 🔧 المكونات الرئيسية

### Component 1: ReportsCluster
```php
class ReportsCluster extends Cluster
{
    protected static ?string $navigationLabel = 'التقارير';
    protected static ?string $navigationGroup = 'التقارير';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;
    protected static ?int $navigationSort = 2;
    protected static ?string $slug = 'reports';
}
```

### Component 2: Report Page (مثال)
```php
class VehiclesReport extends Page
{
    protected static ?string $cluster = ReportsCluster::class; // ⭐ الربط بالـ Cluster
    protected static string $view = 'filament.clusters.reports.pages.vehicles-report';
    
    public function getViewData(): array
    {
        return [
            'vehicles' => Vehicle::with(['model', 'type', 'agency'])->get(),
            'reportDate' => now()->format('Y-m-d'),
            'reportTime' => now()->format('H:i'),
        ];
    }
}
```

### Component 3: Print Layout
```blade
<!-- print.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <style>
        @page { size: A4; margin: 1.5cm; }
        @media print { /* تحسينات الطباعة */ }
    </style>
</head>
<body>
    <div class="page">
        <div class="report-header"><!-- رأس رسمي --></div>
        <div class="report-info"><!-- معلومات التقرير --></div>
        @yield('content') <!-- محتوى التقرير -->
        <div class="report-footer"><!-- التوقيعات --></div>
    </div>
</body>
</html>
```

### Component 4: Report View (مثال)
```blade
<!-- vehicles-report.blade.php -->
<x-filament-panels::page>
    @extends('filament.clusters.reports.layouts.print', [...])
    
    @section('content')
        <div class="summary-box"><!-- ملخص --></div>
        <table class="report-table"><!-- جدول البيانات --></table>
    @endsection
</x-filament-panels::page>
```

---

## 🎨 CSS Classes المتوفرة

### Layout Classes
- `.page` - حاوية الصفحة الرئيسية
- `.report-header` - رأس التقرير
- `.report-info` - معلومات التقرير
- `.report-footer` - تذييل التقرير

### Content Classes
- `.summary-box` - صندوق الملخص
- `.summary-title` - عنوان الملخص
- `.summary-content` - محتوى الملخص
- `.summary-item` - عنصر في الملخص
- `.summary-item-label` - تسمية العنصر
- `.summary-item-value` - قيمة العنصر

### Table Classes
- `.report-table` - جدول التقرير
- `.report-table thead` - رأس الجدول
- `.report-table tbody` - جسم الجدول

### Status Classes
- `.status-badge` - Badge أساسي
- `.status-active` - حالة نشط (أخضر)
- `.status-inactive` - حالة غير نشط (أحمر)
- `.status-maintenance` - تحت الصيانة (برتقالي)
- `.status-pending` - قيد الانتظار (أزرق)
- `.status-completed` - مكتملة (أخضر)

### Utility Classes
- `.print-button` - زر الطباعة
- `.no-print` - إخفاء عند الطباعة
- `.signatures` - منطقة التوقيعات
- `.signature-box` - صندوق توقيع واحد

---

## 🚀 سير العمل (Workflow)

### إضافة تقرير جديد

```
1. إنشاء Page Class
   ↓
   app/Filament/Clusters/Reports/Pages/NewReport.php
   
2. ربطه بالـ Cluster
   ↓
   protected static ?string $cluster = ReportsCluster::class;
   
3. إنشاء Blade View
   ↓
   resources/views/filament/clusters/reports/pages/new-report.blade.php
   
4. استخدام Layout الموحد
   ↓
   @extends('filament.clusters.reports.layouts.print')
   
5. إضافة المحتوى
   ↓
   @section('content') ... @endsection
   
6. التأكد من ظهوره
   ↓
   php artisan optimize:clear
```

---

## 📊 إحصائيات الوحدة

- **عدد الملفات**: 17 ملف
- **عدد التقارير**: 5 تقارير جاهزة
- **عدد الـ Views**: 6 views (1 layout + 5 pages)
- **عدد الـ Classes**: 6 classes (1 cluster + 5 pages)
- **أسطر الكود**: ~1500 سطر
- **الوقت المتوقع للإضافة**: 5-10 دقائق لكل تقرير جديد

---

## ✅ Checklist للتأكد من العمل

- [x] Cluster موجود في `app/Filament/Clusters/Reports/`
- [x] Pages موجودة في `app/Filament/Clusters/Reports/Pages/`
- [x] Views موجودة في `resources/views/filament/clusters/reports/`
- [x] Layout موحد في `layouts/print.blade.php`
- [x] AdminPanelProvider محدّث بـ `discoverClusters()`
- [x] Cache منظف بـ `php artisan optimize:clear`
- [x] التقارير تظهر في السايدبار تحت "التقارير"
- [x] الطباعة تعمل بشكل صحيح (A4, RTL)
- [x] التوثيق متوفر (README.md + GUIDE.md)

---

## 🎓 مفاهيم Filament المستخدمة

### Clusters
- **ما هو؟** طريقة لتجميع الصفحات تحت عنصر واحد في Navigation
- **متى نستخدمه؟** عند وجود مجموعة من الصفحات المرتبطة (مثل التقارير)
- **البديل؟** Navigation Groups (لكن Clusters أفضل للقوائم الفرعية)

### Pages
- **ما هي؟** صفحات مخصصة في Filament
- **الفرق عن Resources؟** Pages لا تحتوي على CRUD تلقائي
- **الاستخدام؟** مثالية للتقارير، Dashboards، صفحات مخصصة

### Views
- **Blade Templates** مع دعم كامل لـ Filament Components
- **يمكن استخدام**: Livewire, Alpine.js, Tailwind CSS
- **التخصيص**: سهل جداً عبر CSS مخصص

---

## 🎉 الخلاصة

تم بناء وحدة تقارير متكاملة باستخدام:
- ✅ **Clusters** للقوائم الفرعية
- ✅ **Pages** لصفحات التقارير
- ✅ **Blade Views** للعرض
- ✅ **CSS مخصص** للطباعة
- ✅ **RTL Support** كامل
- ✅ **A4 Format** قياسي

البنية قابلة للتوسع ومنظمة ومتوافقة مع أفضل ممارسات Filament! 🚀

