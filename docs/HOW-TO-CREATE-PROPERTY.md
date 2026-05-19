# دليل إنشاء عقار جديد - خطوة بخطوة

## 📋 نظرة عامة

هذا الدليل يشرح **الخطوات الصحيحة** لإنشاء عقار جديد عبر API.

---

## ⚠️ مهم جداً

قبل إنشاء العقار، يجب الحصول على القيم الصحيحة من الـ Public APIs:
- ❌ **لا تستخدم** أرقام عشوائية
- ✅ **استخدم** القيم الفعلية من قاعدة البيانات

---

## 🔢 الخطوات بالترتيب

### الخطوة 1️⃣: الحصول على أنواع العقارات

**Endpoint:**
```http
GET {{base_url}}/api/public/property-types
```

**Response مثال:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "شقة",
      "icon": "fa-building",
      "description": "شقة سكنية"
    },
    {
      "id": 2,
      "name": "فيلا",
      "icon": "fa-home",
      "description": "فيلا مستقلة"
    },
    {
      "id": 3,
      "name": "أرض",
      "icon": "fa-map",
      "description": "قطعة أرض"
    },
    {
      "id": 4,
      "name": "عمارة",
      "icon": "fa-building",
      "description": "عمارة كاملة"
    }
  ]
}
```

**اختر:**
- إذا تريد شقة → `property_type_id: 1`
- إذا تريد فيلا → `property_type_id: 2`
- إذا تريد أرض → `property_type_id: 3`

---

### الخطوة 2️⃣: الحصول على أنواع العروض

**Endpoint:**
```http
GET {{base_url}}/api/public/offer-types
```

**Response مثال:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "للبيع",
      "description": "عقار معروض للبيع"
    },
    {
      "id": 2,
      "name": "للإيجار",
      "description": "عقار معروض للإيجار"
    }
  ]
}
```

**اختر:**
- إذا تريد بيع → `offer_type_id: 1`
- إذا تريد إيجار → `offer_type_id: 2`

---

### الخطوة 3️⃣: الحصول على المحافظات

**Endpoint:**
```http
GET {{base_url}}/api/public/governorates
```

**Response مثال:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "صنعاء",
      "name_en": "Sana'a"
    },
    {
      "id": 2,
      "name_ar": "عدن",
      "name_en": "Aden"
    },
    {
      "id": 3,
      "name_ar": "تعز",
      "name_en": "Taiz"
    }
  ]
}
```

**اختر:**
- إذا العقار في صنعاء → `governorate_id: 1`
- إذا العقار في عدن → `governorate_id: 2`

---

### الخطوة 4️⃣: الحصول على المديريات (اختياري)

**Endpoint:**
```http
GET {{base_url}}/api/public/governorates/1/districts
```

**ملاحظة:** استبدل `1` برقم المحافظة التي اخترتها

**Response مثال:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "الصافية",
      "name_en": "Al Safiyah",
      "governorate_id": 1
    },
    {
      "id": 2,
      "name_ar": "حدة",
      "name_en": "Hadda",
      "governorate_id": 1
    }
  ]
}
```

**اختر:**
- إذا العقار في الصافية → `district_id: 1`
- إذا العقار في حدة → `district_id: 2`

---

### الخطوة 5️⃣: الحصول على الأحياء (اختياري)

**Endpoint:**
```http
GET {{base_url}}/api/public/districts/1/neighborhoods
```

**ملاحظة:** استبدل `1` برقم المديرية التي اخترتها

**Response مثال:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "شارع الزبيري",
      "name_en": "Al Zubairi Street",
      "district_id": 1
    },
    {
      "id": 2,
      "name_ar": "شارع الستين",
      "name_en": "60 Street",
      "district_id": 1
    }
  ]
}
```

**اختر:**
- إذا العقار في شارع الزبيري → `neighborhood_id: 1`
- إذا العقار في شارع الستين → `neighborhood_id: 2`

---

### الخطوة 6️⃣: إنشاء العقار

**Endpoint:**
```http
POST {{base_url}}/api/office/properties
Authorization: Bearer {{token}}
Content-Type: application/json
```

**Body:**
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
  "neighborhood_id": 1,
  "address": "شارع الزبيري، الصافية، صنعاء",
  "status": "available"
}
```

**Response:**
```json
{
  "success": true,
  "message": "تم إضافة العقار بنجاح",
  "data": {
    "id": 90,
    "title": "شقة للبيع في صنعاء",
    "office_name": "مكتب شبوة",
    "office_phone": "987654321",
    "office_whatsapp_number": "123456789",
    "property_type_name": "شقة",
    "offer_type_name": "للبيع",
    "price": 50000000,
    "governorate_name": "صنعاء",
    "district_name": "الصافية",
    "neighborhood_name": "شارع الزبيري",
    "status": "available",
    "created_at": "2026-05-13 15:30:00"
  }
}
```

---

## 📝 مثال كامل في Postman

### 1. افتح Postman

### 2. نفذ الطلبات بالترتيب:

```
1. Public APIs → 1.4 Get Property Types
   ↓ احفظ property_type_id
   
2. Public APIs → 1.5 Get Offer Types
   ↓ احفظ offer_type_id
   
3. Public APIs → 1.1 Get Governorates
   ↓ احفظ governorate_id
   
4. Public APIs → 1.2 Get Districts by Governorate
   ↓ احفظ district_id (اختياري)
   
5. Public APIs → 1.3 Get Neighborhoods by District
   ↓ احفظ neighborhood_id (اختياري)
   
6. Properties → 8.2 Create Property
   ↓ استخدم القيم المحفوظة
```

### 3. مثال بالقيم الفعلية:

```json
{
  "property_type_id": 1,      // من الخطوة 1
  "offer_type_id": 1,          // من الخطوة 2
  "title": "شقة للبيع",
  "description": "شقة جميلة",
  "price": 50000,
  "governorate_id": 1,         // من الخطوة 3
  "district_id": 1,            // من الخطوة 4
  "neighborhood_id": 1                 // من الخطوة 5
}
```

---

## ✅ الحقول المطلوبة

| الحقل | النوع | مطلوب | الوصف |
|------|------|-------|-------|
| `property_type_id` | integer | ✅ نعم | نوع العقار (من 1.4) |
| `offer_type_id` | integer | ✅ نعم | نوع العرض (من 1.5) |
| `title` | string | ✅ نعم | عنوان العقار |
| `description` | string | ✅ نعم | وصف العقار |
| `price` | number | ✅ نعم | السعر بالريال |
| `governorate_id` | integer | ✅ نعم | المحافظة (من 1.1) |

---

## 🔧 الحقول الاختيارية

| الحقل | النوع | الوصف |
|------|------|-------|
| `price_negotiable` | boolean | قابل للتفاوض (true/false) |
| `district_id` | integer | المديرية (من 1.2) |
| `neighborhood_id` | integer | الحي (من 1.3) |
| `address` | string | العنوان التفصيلي |
| `latitude` | decimal | خط العرض (GPS) |
| `longitude` | decimal | خط الطول (GPS) |
| `status` | string | الحالة (available, reserved, sold, rented) |

---

## 🚫 أخطاء شائعة

### خطأ 1: استخدام ID غير موجود

```json
{
  "property_type_id": 999  // ❌ هذا الرقم غير موجود
}
```

**الحل:** استخدم القيم من Public APIs

---

### خطأ 2: نسيان الحقول المطلوبة

```json
{
  "title": "شقة للبيع"
  // ❌ نسيت property_type_id, offer_type_id, إلخ
}
```

**Response:**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "property_type_id": ["نوع العقار مطلوب"],
    "offer_type_id": ["نوع العرض مطلوب"]
  }
}
```

---

### خطأ 3: استخدام district_id من محافظة أخرى

```json
{
  "governorate_id": 1,  // صنعاء
  "district_id": 50     // ❌ هذه المديرية تابعة لعدن
}
```

**الحل:** تأكد أن المديرية تابعة للمحافظة المختارة

---

## 💡 نصائح مهمة

### 1. احفظ القيم في متغيرات Postman

في Postman، يمكنك حفظ القيم:
```javascript
// في Tests tab للطلب
pm.environment.set("property_type_id", pm.response.json().data[0].id);
```

### 2. استخدم Pre-request Script

```javascript
// في Pre-request Script
if (!pm.environment.get("property_type_id")) {
    console.log("⚠️ يجب تنفيذ Get Property Types أولاً");
}
```

### 3. معلومات الاتصال تلقائية

لا تحتاج إرسال:
- ❌ `contact_name`
- ❌ `contact_phone`
- ❌ `contact_whatsapp`

هذه المعلومات تأتي تلقائياً من معلومات المكتب ✅

---

## 📱 مثال في Mobile App (Flutter/React Native)

```javascript
// 1. احصل على أنواع العقارات
const propertyTypes = await fetch('/api/public/property-types');

// 2. احصل على أنواع العروض
const offerTypes = await fetch('/api/public/offer-types');

// 3. احصل على المحافظات
const governorates = await fetch('/api/public/governorates');

// 4. عرضها في Dropdown للمستخدم
<Dropdown items={propertyTypes} />
<Dropdown items={offerTypes} />
<Dropdown items={governorates} />

// 5. عند الضغط على "إنشاء"
const response = await fetch('/api/office/properties', {
  method: 'POST',
  body: JSON.stringify({
    property_type_id: selectedPropertyType.id,
    offer_type_id: selectedOfferType.id,
    governorate_id: selectedGovernorate.id,
    title: titleInput.value,
    description: descriptionInput.value,
    price: priceInput.value
  })
});
```

---

## 🎯 الخلاصة

**الترتيب الصحيح:**
1. ✅ Get Property Types
2. ✅ Get Offer Types
3. ✅ Get Governorates
4. ✅ (اختياري) Get Districts
5. ✅ (اختياري) Get Neighborhoods
6. ✅ Create Property مع القيم الصحيحة

**لا تنسى:**
- 🔑 استخدم Token في Authorization header
- 📋 استخدم القيم الفعلية من Public APIs
- 📞 معلومات الاتصال تأتي من المكتب تلقائياً

---

## 📚 ملفات ذات صلة

- `Aqar-Office-API.postman_collection.json` - مجموعة Postman الكاملة
- `docs/POSTMAN-COLLECTION-UPDATE.md` - تحديثات Collection
- `docs/CONTACT-FIELDS-REMOVAL.md` - تفاصيل إزالة حقول الاتصال
