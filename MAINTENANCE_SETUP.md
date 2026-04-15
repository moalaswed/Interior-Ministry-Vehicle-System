# قائمة الصيانة - نظام إدارة مركبات وزارة الداخلية

## ✅ تم الإنجاز

تم بنجاح إضافة قائمة رئيسية جديدة بإسم **"الصيانة"** مع 4 قوائم فرعية:

### 📋 القوائم الفرعية

#### 1. أنواع الصيانة (Maintenance Types)
- **الموقع**: `/admin/maintenance-types`
- **الوصف**: إدارة أنواع الصيانة المختلفة (دورية، طارئة، وقائية، إلخ)
- **البيانات**: تعتمد على جدول `lookups` بنوع `maintenance_type`
- **البيانات الافتراضية المضافة**:
  - صيانة دورية
  - صيانة طارئة
  - صيانة وقائية
  - إصلاح عطل
  - تغيير زيت
  - فحص شامل
  - إصلاح كهربائي
  - إصلاح ميكانيكي
  - صيانة فرامل
  - صيانة إطارات

#### 2. قطع الغيار (Spare Parts)
- **الموقع**: `/admin/spare-parts`
- **الوصف**: إدارة قطع الغيار المستخدمة في الصيانة
- **الحقول**:
  - رمز القطعة (SKU) - فريد
  - اسم قطعة الغيار
  - وحدة القياس (قطعة، لتر، كجم، إلخ)
  - الحد الأدنى للمخزون (للتنبيهات)

#### 3. جدولة الصيانة (Maintenance Schedules)
- **الموقع**: `/admin/maintenance-schedules`
- **الوصف**: جدولة الصيانة الدورية والقادمة للمركبات
- **الحقول**:
  - المركبة (من قائمة المركبات)
  - نوع الصيانة (من أنواع الصيانة)
  - المسافة بالكيلومتر (للصيانة الدورية)
  - تاريخ آخر صيانة
  - تاريخ الصيانة القادمة
  - الحالة (نشط/غير نشط)
- **مميزات**:
  - تنبيهات ملونة للمواعيد المتأخرة (أحمر) أو القادمة (أخضر)
  - الترتيب الافتراضي حسب تاريخ الصيانة القادمة

#### 4. سجلات الصيانة (Maintenance Work Orders)
- **الموقع**: `/admin/maintenance-work-orders`
- **الوصف**: سجلات أوامر العمل للصيانة المنفذة أو الجارية
- **الحقول**:
  - المركبة (من قائمة المركبات)
  - نوع الصيانة (من أنواع الصيانة)
  - تاريخ فتح أمر العمل
  - تاريخ إغلاق أمر العمل
  - الحالة (مفتوح، قيد التنفيذ، في انتظار قطع الغيار، مغلق)
  - وصف العمل
  - ملاحظات
  - موعد الصيانة القادمة
- **مميزات**:
  - ألوان مختلفة للحالات
  - تتبع من أنشأ الأمر
  - ربط مع المركبات والدلائل

## 🔗 العلاقات بين الجداول

### قاعدة البيانات
```
vehicles (المركبات)
  ├── maintenance_work_orders (سجلات الصيانة)
  │     └── maintenance_items (بنود الصيانة)
  │           └── spare_parts (قطع الغيار)
  └── maintenance_schedule (جدولة الصيانة)

lookups (الدلائل)
  └── maintenance_type (أنواع الصيانة)
```

## 📁 الملفات المضافة

### Resources
```
app/Filament/Resources/
├── MaintenanceTypes/
│   ├── MaintenanceTypeResource.php
│   ├── Schemas/MaintenanceTypeForm.php
│   ├── Tables/MaintenanceTypesTable.php
│   └── Pages/
│       ├── ListMaintenanceTypes.php
│       └── EditMaintenanceType.php
│
├── SpareParts/
│   ├── SparePartResource.php
│   ├── Schemas/SparePartForm.php
│   ├── Tables/SparePartsTable.php
│   └── Pages/
│       ├── ListSpareParts.php
│       ├── CreateSparePart.php
│       └── EditSparePart.php
│
├── MaintenanceSchedules/
│   ├── MaintenanceScheduleResource.php
│   ├── Schemas/MaintenanceScheduleForm.php
│   ├── Tables/MaintenanceSchedulesTable.php
│   └── Pages/
│       ├── ListMaintenanceSchedules.php
│       ├── CreateMaintenanceSchedule.php
│       └── EditMaintenanceSchedule.php
│
└── MaintenanceWorkOrders/
    ├── MaintenanceWorkOrderResource.php
    ├── Schemas/MaintenanceWorkOrderForm.php
    ├── Tables/MaintenanceWorkOrdersTable.php
    └── Pages/
        ├── ListMaintenanceWorkOrders.php
        ├── CreateMaintenanceWorkOrder.php
        └── EditMaintenanceWorkOrder.php
```

### Models (محدثة)
- `app/Models/Lookup.php` - أضيف `MAINTENANCE_TYPE`
- `app/Models/MaintenanceWorkOrder.php` - أضيفت العلاقات
- `app/Models/MaintenanceSchedule.php` - أضيفت العلاقات
- `app/Models/MaintenanceItem.php` - أضيفت العلاقات
- `app/Models/Vehicle.php` - أضيفت العلاقات

### Migration
- `database/migrations/2025_12_30_185654_add_maintenance_type_to_lookups_enum.php`

### Seeder
- `database/seeders/MaintenanceTypeSeeder.php`

## 🎨 الأيقونات المستخدمة

- **الصيانة** (القائمة الرئيسية): 🔧 `heroicon-o-wrench-screwdriver`
- **أنواع الصيانة**: 🔧 `heroicon-o-wrench-screwdriver`
- **قطع الغيار**: ⚙️ `heroicon-o-cog`
- **جدولة الصيانة**: 📅 `heroicon-o-calendar-days`
- **سجلات الصيانة**: 📋 `heroicon-o-clipboard-document-list`

## 🚀 كيفية الاستخدام

1. **إضافة أنواع صيانة جديدة**: انتقل إلى `الصيانة > أنواع الصيانة` وأضف أنواع حسب احتياجاتك

2. **إضافة قطع غيار**: انتقل إلى `الصيانة > قطع الغيار` وأضف قطع الغيار المتوفرة

3. **جدولة صيانة دورية**: انتقل إلى `الصيانة > جدولة الصيانة` واختر المركبة ونوع الصيانة والموعد

4. **تسجيل أمر صيانة**: انتقل إلى `الصيانة > سجلات الصيانة` وأنشئ أمر عمل جديد

## ✨ المميزات

- ✅ ربط كامل مع قاعدة بيانات المركبات والدلائل
- ✅ واجهة عربية كاملة
- ✅ بحث وفلترة متقدمة
- ✅ تنبيهات ملونة للحالات والمواعيد
- ✅ تتبع المستخدمين (من أنشأ السجل)
- ✅ التحقق من صحة البيانات
- ✅ دعم الصيانة الدورية والطارئة
- ✅ إدارة قطع الغيار والمخزون

## 📝 ملاحظات

- جميع البيانات المدخلة تعتمد على البيانات الموجودة في الدلائل والمركبات كما طلبت
- يمكن إضافة المزيد من أنواع الصيانة من خلال واجهة الإدارة
- النظام جاهز للاستخدام الفوري

---
تم الإنشاء بواسطة: AI Assistant
التاريخ: 30 ديسمبر 2025

