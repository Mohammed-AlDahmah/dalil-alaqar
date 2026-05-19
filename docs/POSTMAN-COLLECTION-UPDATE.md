# تحديث Postman Collection - إزالة حقول معلومات الاتصال

## التاريخ
13 مايو 2026

## الإصدار
v2.1

## التغييرات

### 1. إزالة حقول معلومات الاتصال من طلبات العقارات

تم إزالة الحقول التالية من طلبات إنشاء وتحديث العقارات:
- `contact_name`
- `contact_phone`
- `contact_whatsapp`

### 2. طلب إنشاء عقار (8.2 Create Property)

#### قبل التحديث:
```json
{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع في صنعاء",
  "description": "شقة دور ثاني، 150 متر، 3 غرف نوم، 2 حمام، صالة، مطبخ",
  "price": 50000000,
  "price_negotiable": true,
  "governorate_id": 1,
  "district_id": 1,
  "contact_name": "أحمد",
  "contact_phone": "777123456",
  "contact_whatsapp": "777123456",
  "status": "available"
}
```

#### بعد التحديث:
```json
{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع في صنعاء",
  "description": "شقة دور ثاني، 150 متر، 3 غرف نوم، 2 حمام، صالة، مطبخ",
  "price": 50000000,
  "price_negotiable": true,
  "governorate_id": 1,
  "district_id": 1,
  "status": "available"
}
```

**ملاحظة**: معلومات الاتصال تأتي الآن تلقائياً من معلومات المكتب

### 3. إضافة مثال جديد (8.2b Create Property - Full Example)

تم إضافة مثال كامل يوضح جميع الحقول الاختيارية:

```json
{
  "property_type_id": 2,
  "offer_type_id": 2,
  "title": "فيلا فاخرة للإيجار في حدة",
  "description": "فيلا دورين، 300 متر، 5 غرف نوم، 4 حمامات، صالتين، مطبخ كبير، حديقة، موقف سيارات",
  "price": 200000,
  "price_negotiable": false,
  "governorate_id": 1,
  "district_id": 2,
  "neighborhood_id": 3,
  "address": "شارع الستين، حدة، صنعاء",
  "latitude": 15.3694,
  "longitude": 44.1910,
  "status": "available"
}
```

### 4. تحديث وصف طلب تحديث العقار (8.5 Update Property)

تم تحديث الوصف ليوضح:
- جميع الحقول اختيارية
- معلومات الاتصال تأتي من المكتب ولا يمكن تعديلها
- قائمة الحقول القابلة للتحديث

### 5. تحديث وصف Collection

تم تحديث وصف Collection ليتضمن:
```
تحديثات v2.1:
- تم إزالة حقول معلومات الاتصال (contact_name, contact_phone, contact_whatsapp) من العقارات
- معلومات الاتصال تأتي الآن تلقائياً من معلومات المكتب
```

## Response Structure

### عند عرض عقار (GET /api/office/properties/{id})

```json
{
  "success": true,
  "data": {
    "id": 88,
    "title": "شقة للبيع في صنعاء",
    "office_name": "مكتب شبوة",
    "office_phone": "987654321",
    "office_whatsapp_number": "123456789",
    "property_type_name": "شقة",
    "offer_type_name": "للبيع",
    "price": 50000000,
    "governorate_name": "صنعاء",
    "district_name": "الصافية",
    "status": "available",
    ...
  }
}
```

**ملاحظة**: 
- `office_name`: اسم المكتب (بدلاً من contact_name)
- `office_phone`: رقم هاتف المكتب (بدلاً من contact_phone)
- `office_whatsapp_number`: رقم واتساب المكتب (بدلاً من contact_whatsapp)

## كيفية الاستخدام

### 1. استيراد Collection في Postman

1. افتح Postman
2. اضغط على **Import**
3. اختر ملف `Aqar-Office-API.postman_collection.json`
4. اضغط على **Import**

### 2. إعداد المتغيرات

في Postman، قم بإنشاء Environment جديد:

**المتغيرات المطلوبة:**
- `base_url`: `http://127.0.0.1:8000`
- `token`: سيتم تعيينه تلقائياً بعد تسجيل الدخول

### 3. تسجيل الدخول

1. افتح طلب **2.1 Login**
2. عدّل البريد وكلمة المرور في Body
3. اضغط على **Send**
4. سيتم حفظ الـ Token تلقائياً في المتغير `token`

### 4. إنشاء عقار جديد

1. افتح طلب **8.2 Create Property**
2. عدّل البيانات في Body حسب الحاجة
3. **لا تضف** حقول `contact_name`, `contact_phone`, `contact_whatsapp`
4. اضغط على **Send**

**النتيجة**: سيتم إنشاء العقار ومعلومات الاتصال ستأتي من المكتب تلقائياً

## الفوائد

✅ **بساطة**: لا حاجة لإرسال معلومات الاتصال في كل طلب
✅ **اتساق**: معلومات الاتصال دائماً متطابقة مع معلومات المكتب
✅ **سهولة الصيانة**: تحديث معلومات المكتب يؤثر على جميع العقارات تلقائياً

## الملفات المحدثة

- ✅ `Aqar-Office-API.postman_collection.json`
- ✅ `docs/CONTACT-FIELDS-REMOVAL.md`
- ✅ `docs/POSTMAN-COLLECTION-UPDATE.md` (هذا الملف)

## ملاحظات مهمة

1. **Backward Compatibility**: هذا التغيير **غير متوافق** مع الإصدارات السابقة
2. **API Clients**: يجب تحديث جميع API clients لإزالة حقول معلومات الاتصال
3. **Mobile Apps**: يجب تحديث تطبيقات الموبايل لاستخدام `office_*` بدلاً من `contact_*`
4. **Frontend**: تم تحديث `Show.vue` لعرض معلومات المكتب

## الاختبار

### اختبار إنشاء عقار

```bash
POST {{base_url}}/api/office/properties
Authorization: Bearer {{token}}
Content-Type: application/json

{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة اختبار",
  "description": "وصف الشقة",
  "price": 50000,
  "governorate_id": 1
}
```

**النتيجة المتوقعة**:
```json
{
  "success": true,
  "message": "تم إضافة العقار بنجاح",
  "data": {
    "id": 90,
    "title": "شقة اختبار",
    "office_name": "مكتب شبوة",
    "office_phone": "987654321",
    "office_whatsapp_number": "123456789",
    ...
  }
}
```

### اختبار عرض عقار

```bash
GET {{base_url}}/api/office/properties/88
Authorization: Bearer {{token}}
```

**النتيجة المتوقعة**:
- يجب أن تظهر `office_name`, `office_phone`, `office_whatsapp_number`
- يجب ألا تظهر `contact_name`, `contact_phone`, `contact_whatsapp`

## الدعم

إذا واجهت أي مشاكل:
1. تأكد من استخدام أحدث إصدار من Collection (v2.1)
2. تأكد من تحديث معلومات المكتب في **5.2 Update Office Info**
3. راجع `docs/CONTACT-FIELDS-REMOVAL.md` للتفاصيل الفنية
