# إزالة حقول معلومات الاتصال من جدول العقارات

## التاريخ
13 مايو 2026

## المشكلة
كانت حقول معلومات الاتصال (`contact_name`, `contact_phone`, `contact_whatsapp`) موجودة في جدول `properties`، مما يسبب:
- **تكرار غير ضروري**: نفس المعلومات موجودة في جدول `offices`
- **صعوبة الصيانة**: عند تحديث معلومات المكتب، يجب تحديث جميع العقارات
- **عدم الاتساق**: قد تختلف معلومات الاتصال بين العقار والمكتب

## الحل المنفذ
تم حذف حقول معلومات الاتصال من جدول العقارات والاعتماد على معلومات المكتب مباشرة.

## التغييرات المنفذة

### 1. Database Migration
**الملف**: `database/migrations/2026_05_13_152250_remove_contact_fields_from_properties_table.php`

```php
public function up(): void
{
    Schema::table('properties', function (Blueprint $table) {
        $table->dropColumn(['contact_name', 'contact_phone', 'contact_whatsapp']);
    });
}
```

### 2. Property Model
**الملف**: `app/Models/Property.php`

تم إزالة الحقول من `$fillable`:
```php
protected $fillable = [
    'office_id',
    'property_type_id',
    // ... باقي الحقول
    // تم حذف: contact_name, contact_phone, contact_whatsapp
];
```

### 3. Request Validation
**الملفات**:
- `app/Http/Requests/StorePropertyRequest.php`
- `app/Http/Requests/UpdatePropertyRequest.php`

تم إزالة validation rules للحقول الثلاثة:
```php
public function rules(): array
{
    return [
        'property_type_id' => ['required', 'exists:property_types,id'],
        // ... باقي الحقول
        // تم حذف: contact_name, contact_phone, contact_whatsapp
    ];
}
```

### 4. PropertyDTO
**الملف**: `app/DTOs/PropertyDTO.php`

تم استبدال حقول الاتصال بمعلومات المكتب:
```php
// تم حذف:
// public ?string $contact_name;
// public ?string $contact_phone;
// public ?string $contact_whatsapp;

// تم إضافة:
public ?string $office_phone;
public ?string $office_whatsapp_number;
```

في الـ constructor:
```php
$this->office_name = $data['office_name'] ?? $data['office']['name'] ?? null;
$this->office_phone = $data['office_phone'] ?? $data['office']['phone'] ?? null;
$this->office_whatsapp_number = $data['office_whatsapp_number'] ?? $data['office']['whatsapp_number'] ?? null;
```

### 5. PropertyService
**الملف**: `app/Services/PropertyService.php`

تم تحديث `preparePropertyData()` لإضافة معلومات المكتب:
```php
if ($property->office) {
    $data['office_name'] = $property->office->name;
    $data['office_phone'] = $property->office->phone;
    $data['office_whatsapp_number'] = $property->office->whatsapp_number;
}
```

### 6. Frontend (Vue)
**الملف**: `resources/js/Pages/Admin/Property/Show.vue`

تم تحديث عرض معلومات الاتصال:
```vue
<!-- قبل -->
{{ property.contact_name }}
{{ property.contact_phone }}
{{ property.contact_whatsapp }}

<!-- بعد -->
{{ property.office_name }}
{{ property.office_phone }}
{{ property.office_whatsapp }}
```

تم تحديث TypeScript interface:
```typescript
interface Property {
  // تم حذف:
  // contact_name: string | null
  // contact_phone: string | null
  // contact_whatsapp: string | null
  
  // تم إضافة:
  office_phone: string | null
  office_whatsapp_number: string | null
}
```

### 7. Seeder
**الملف**: `database/seeders/ComprehensiveTestDataSeeder.php`

تم إزالة تعيين حقول الاتصال عند إنشاء العقارات:
```php
// تم حذف:
// 'contact_name' => $office->name,
// 'contact_phone' => $office->phone,
// 'contact_whatsapp' => $office->whatsapp_number,
```

## API Response Structure

### قبل التغيير
```json
{
  "id": 1,
  "office_name": "مكتب شبوة العقاري",
  "contact_name": "مكتب شبوة العقاري",
  "contact_phone": "777123456",
  "contact_whatsapp": "777123456"
}
```

### بعد التغيير
```json
{
  "id": 1,
  "office_name": "مكتب شبوة العقاري",
  "office_phone": "777123456",
  "office_whatsapp_number": "777123456"
}
```

## المميزات

✅ **لا تكرار**: معلومات الاتصال موجودة في مكان واحد فقط (جدول offices)
✅ **سهولة الصيانة**: تحديث معلومات المكتب يؤثر تلقائياً على جميع العقارات
✅ **الاتساق**: معلومات الاتصال دائماً متطابقة بين العقار والمكتب
✅ **بساطة**: كود أقل وأنظف

## التأثير على API

### POST /api/office/properties
**قبل**:
```json
{
  "title": "شقة للبيع",
  "contact_name": "أحمد",
  "contact_phone": "777123456",
  "contact_whatsapp": "777123456"
}
```

**بعد**:
```json
{
  "title": "شقة للبيع"
  // لا حاجة لإرسال معلومات الاتصال - يتم استخدام معلومات المكتب تلقائياً
}
```

### GET /api/office/properties/{id}
**Response** يتضمن الآن:
```json
{
  "office_name": "اسم المكتب",
  "office_phone": "رقم هاتف المكتب",
  "office_whatsapp_number": "واتساب المكتب"
}
```

## الاختبار

### 1. اختبار إنشاء عقار جديد
```bash
POST /api/office/properties
{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع",
  "description": "شقة جميلة",
  "price": 50000,
  "governorate_id": 1
}
```

**النتيجة المتوقعة**: يتم إنشاء العقار بنجاح، ومعلومات الاتصال تأتي من المكتب

### 2. اختبار عرض عقار
```bash
GET /api/office/properties/88
```

**النتيجة المتوقعة**: 
- `office_name`: اسم المكتب
- `office_phone`: رقم هاتف المكتب
- `office_whatsapp_number`: واتساب المكتب

### 3. اختبار لوحة التحكم
- افتح صفحة "جميع العقارات"
- اضغط على "عرض" لأي عقار
- تحقق من قسم "معلومات الاتصال"
- يجب أن تظهر معلومات المكتب بشكل صحيح

## الملفات المعدلة

1. ✅ `database/migrations/2026_05_13_152250_remove_contact_fields_from_properties_table.php` (جديد)
2. ✅ `database/migrations/2026_05_07_090953_create_properties_table.php` (تم تحديثه سابقاً)
3. ✅ `app/Models/Property.php`
4. ✅ `app/Http/Requests/StorePropertyRequest.php`
5. ✅ `app/Http/Requests/UpdatePropertyRequest.php`
6. ✅ `app/DTOs/PropertyDTO.php`
7. ✅ `app/Services/PropertyService.php`
8. ✅ `resources/js/Pages/Admin/Property/Show.vue`
9. ✅ `database/seeders/ComprehensiveTestDataSeeder.php`

## ملاحظات

- التغيير **غير قابل للعكس** بسهولة (البيانات القديمة في الحقول المحذوفة ستُفقد)
- إذا كنت بحاجة للعودة، استخدم `php artisan migrate:rollback`
- تأكد من تحديث أي API documentation خارجية

## الخطوات التالية

- [ ] تحديث `docs/EMPLOYEE-API-GUIDE.md`
- [ ] تحديث `Aqar-Office-API.postman_collection.json`
- [ ] اختبار API بشكل كامل
- [ ] إعلام فريق Frontend بالتغييرات
