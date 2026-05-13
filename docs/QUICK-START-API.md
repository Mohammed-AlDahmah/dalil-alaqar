# 🚀 دليل البداية السريع - API

## للمبرمجين الجدد

إذا كنت مبرمج جديد على المشروع، اتبع هذه الخطوات:

---

## 📦 1. استيراد Postman Collection

1. افتح Postman
2. اضغط **Import**
3. اختر ملف `Aqar-Office-API.postman_collection.json`
4. اضغط **Import**

---

## 🔐 2. تسجيل الدخول

```http
POST http://127.0.0.1:8000/api/office/login

{
  "email": "s@gmail.com",
  "password": "password"
}
```

**احفظ الـ Token من Response** ✅

---

## 📋 3. قبل إنشاء عقار - احصل على القيم

### أ) أنواع العقارات
```http
GET http://127.0.0.1:8000/api/public/property-types
```
**احفظ:** `id` للنوع الذي تريده (شقة، فيلا، أرض، إلخ)

### ب) أنواع العروض
```http
GET http://127.0.0.1:8000/api/public/offer-types
```
**احفظ:** `id` للعرض الذي تريده (للبيع، للإيجار)

### ج) المحافظات
```http
GET http://127.0.0.1:8000/api/public/governorates
```
**احفظ:** `id` للمحافظة

---

## ✨ 4. إنشاء عقار

```http
POST http://127.0.0.1:8000/api/office/properties
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع",
  "description": "شقة جميلة",
  "price": 50000,
  "governorate_id": 1
}
```

**ملاحظة:** معلومات الاتصال (الاسم، الهاتف، الواتساب) تأتي تلقائياً من المكتب ❌ لا ترسلها

---

## 🎯 الترتيب الصحيح

```
1. تسجيل الدخول → احصل على Token
2. Get Property Types → احصل على property_type_id
3. Get Offer Types → احصل على offer_type_id
4. Get Governorates → احصل على governorate_id
5. Create Property → استخدم القيم السابقة
```

---

## ⚠️ أخطاء شائعة

### ❌ خطأ: استخدام أرقام عشوائية
```json
{
  "property_type_id": 999  // غير موجود!
}
```

### ✅ صحيح: استخدام القيم من API
```json
{
  "property_type_id": 1  // من Get Property Types
}
```

---

### ❌ خطأ: إرسال معلومات الاتصال
```json
{
  "contact_name": "أحمد",      // ❌ لا ترسل
  "contact_phone": "777123",   // ❌ لا ترسل
  "contact_whatsapp": "777123" // ❌ لا ترسل
}
```

### ✅ صحيح: بدون معلومات الاتصال
```json
{
  "title": "شقة للبيع",
  "property_type_id": 1
  // معلومات الاتصال تأتي من المكتب تلقائياً ✅
}
```

---

## 📚 ملفات مهمة

| الملف | الوصف |
|------|-------|
| `HOW-TO-CREATE-PROPERTY.md` | دليل مفصل لإنشاء عقار |
| `POSTMAN-COLLECTION-UPDATE.md` | تحديثات Collection |
| `CONTACT-FIELDS-REMOVAL.md` | تفاصيل فنية |
| `EMPLOYEE-API-GUIDE.md` | دليل API الموظفين |

---

## 🆘 تحتاج مساعدة؟

1. راجع `HOW-TO-CREATE-PROPERTY.md` للتفاصيل الكاملة
2. تحقق من Postman Collection - كل endpoint له وصف مفصل
3. تأكد من استخدام القيم من Public APIs

---

## 🎉 نصيحة أخيرة

**في Postman:**
- افتح أي endpoint
- اقرأ الـ **Description** في الأسفل
- فيه شرح مفصل وأمثلة ✨
