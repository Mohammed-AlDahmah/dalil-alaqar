# 📘 تعليمات تحديث Postman Collection

## 🎯 ما تم إضافته:

تم إنشاء قسم جديد كامل: **"6. Subscriptions & Payments"**

يحتوي على **9 endpoints** جديدة موزعة على 3 أقسام فرعية:
1. **Plans (الباقات)** - 2 endpoints
2. **Subscription (الاشتراك)** - 3 endpoints
3. **Payments (المدفوعات)** - 4 endpoints

---

## 📦 الملف الجديد:

الملف: `POSTMAN-SUBSCRIPTION-SECTION.json`

هذا الملف يحتوي على القسم الجديد بالكامل بصيغة JSON جاهز للإضافة.

---

## 🔧 طريقة التحديث:

### **الطريقة 1: يدوياً في Postman (الأسهل)**

1. افتح Postman
2. افتح Collection: "Aqar Office API - v2.2"
3. اضغط على "..." بجانب اسم Collection
4. اختر "Add Folder"
5. سمّها: "6. Subscriptions & Payments"
6. أضف الـ endpoints يدوياً من الملف `POSTMAN-SUBSCRIPTION-SECTION.json`

### **الطريقة 2: استيراد القسم**

1. افتح ملف `POSTMAN-SUBSCRIPTION-SECTION.json`
2. انسخ المحتوى
3. في Postman، اذهب إلى Collection
4. اضغط "Import"
5. الصق المحتوى
6. سيتم إضافة القسم تلقائياً

### **الطريقة 3: تحديث ملف JSON مباشرة**

1. افتح `Aqar-Office-API-v2.2.postman_collection.json`
2. ابحث عن `"item": [` (القائمة الرئيسية)
3. أضف محتوى `POSTMAN-SUBSCRIPTION-SECTION.json` بعد القسم "5. Profile"
4. احفظ الملف
5. في Postman: Delete Collection → Import الملف المحدث

---

## 📋 القسم الجديد - نظرة عامة:

### **6.1 Get All Plans**
```
GET {{base_url}}/api/office/plans
```
عرض جميع الباقات المتاحة

### **6.2 Get Plan Details**
```
GET {{base_url}}/api/office/plans/{id}
```
تفاصيل باقة محددة

### **6.3 Get Current Subscription**
```
GET {{base_url}}/api/office/subscription
```
عرض الاشتراك الحالي

### **6.4 Request Renewal** ⭐
```
POST {{base_url}}/api/office/subscription/renew
Body (form-data):
  - plan_id: 2
  - billing_period: monthly
  - payment_method: bank_transfer
  - payment_proof: [file]
  - notes: (optional)
```
طلب تجديد/اشتراك جديد

### **6.4b Request Renewal (Example - Quarterly)**
```
POST {{base_url}}/api/office/subscription/renew
```
مثال: تجديد ربع سنوي

### **6.5 Get All Payments**
```
GET {{base_url}}/api/office/payments?per_page=15&status=pending
```
سجل المدفوعات (مع فلترة)

### **6.6 Get Pending Payments**
```
GET {{base_url}}/api/office/payments?status=pending
```
المدفوعات المعلقة فقط

### **6.7 Get Confirmed Payments**
```
GET {{base_url}}/api/office/payments?status=confirmed
```
المدفوعات المؤكدة فقط

### **6.8 Get Payment Details**
```
GET {{base_url}}/api/office/payments/{id}
```
تفاصيل دفعة محددة

### **6.9 Get Payment Stats**
```
GET {{base_url}}/api/office/payments/stats
```
إحصائيات المدفوعات

---

## 🎨 البنية الجديدة:

```
Aqar Office API - v2.2
├── 1. Authentication
├── 2. Properties
│   ├── 📂 Basic Data
│   ├── 📂 Property Management
│   └── 📂 Property Images
├── 3. Employees
├── 4. Office Info
├── 5. Profile
├── 6. Subscriptions & Payments ⭐ جديد
│   ├── 📂 Plans (الباقات)
│   │   ├── 6.1 Get All Plans
│   │   └── 6.2 Get Plan Details
│   ├── 📂 Subscription (الاشتراك)
│   │   ├── 6.3 Get Current Subscription
│   │   ├── 6.4 Request Renewal
│   │   └── 6.4b Request Renewal (Example)
│   └── 📂 Payments (المدفوعات)
│       ├── 6.5 Get All Payments
│       ├── 6.6 Get Pending Payments
│       ├── 6.7 Get Confirmed Payments
│       ├── 6.8 Get Payment Details
│       └── 6.9 Get Payment Stats
├── 7. Dashboard
└── 8. Subscription (القديم - يمكن حذفه)
```

---

## ⚠️ ملاحظات مهمة:

1. **القسم القديم "8. Subscription":**
   - يحتوي فقط على endpoint واحد (Get Current Subscription)
   - تم دمجه في القسم الجديد (6.3)
   - يمكنك حذف القسم القديم

2. **الترقيم:**
   - القسم الجديد رقمه 6
   - إذا كان عندك قسم 6 موجود، غير الترقيم

3. **التوثيق:**
   - كل endpoint له description مفصل
   - يوضح الحقول المطلوبة والاختيارية
   - يحتوي على أمثلة واضحة

4. **form-data:**
   - endpoint "Request Renewal" يستخدم form-data (لأن فيه ملف)
   - باقي الـ endpoints تستخدم JSON

---

## 🧪 الاختبار:

بعد التحديث، اختبر:

1. ✅ `GET /api/office/plans` - يجب أن يعرض الباقات
2. ✅ `POST /api/office/subscription/renew` - يجب أن يقبل الطلب
3. ✅ `GET /api/office/payments` - يجب أن يعرض المدفوعات

---

## 📝 التحديث النهائي:

بعد إضافة القسم الجديد:

1. غير اسم Collection إلى: **"Aqar Office API - v2.3"**
2. حدث الوصف:
```
مجموعة كاملة لاختبار API المكاتب العقارية (48 endpoint)

الإصدار: v2.3
التاريخ: 14 مايو 2026

تحديثات v2.3:
- إضافة نظام الاشتراكات والتجديد (9 endpoints جديدة)
- إضافة قسم Plans (عرض الباقات)
- إضافة قسم Subscription (طلب تجديد)
- إضافة قسم Payments (سجل المدفوعات)
```

3. Export Collection الجديدة
4. احفظها باسم: `Aqar-Office-API-v2.3.postman_collection.json`

---

## ✅ الخلاصة:

- ✅ 9 endpoints جديدة
- ✅ 3 أقسام فرعية منظمة
- ✅ توثيق كامل لكل endpoint
- ✅ أمثلة واضحة
- ✅ جاهز للاستخدام

---

**التاريخ:** 2026-05-14  
**الحالة:** ✅ جاهز للإضافة
