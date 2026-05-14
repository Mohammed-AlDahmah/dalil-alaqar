# 📋 ملخص نظام التجديد - للمبرمج

## 🎯 ما تم إضافته:

### **1. APIs جديدة:**
```
✅ GET  /api/office/plans                    - عرض الباقات
✅ GET  /api/office/plans/{id}               - تفاصيل باقة
✅ GET  /api/office/subscription             - الاشتراك الحالي (موجود مسبقاً)
✅ POST /api/office/subscription/renew       - طلب تجديد (جديد)
✅ GET  /api/office/payments                 - سجل المدفوعات
✅ GET  /api/office/payments/{id}            - تفاصيل دفعة
✅ GET  /api/office/payments/stats           - إحصائيات
```

---

## 📦 الملفات الجديدة:

### **Controllers:**
1. ✅ `app/Http/Controllers/Api/OfficePlanController.php`
2. ✅ `app/Http/Controllers/Api/OfficePaymentController.php`
3. ✅ `app/Http/Controllers/Api/OfficeSubscriptionController.php` (محدث)

### **Requests:**
1. ✅ `app/Http/Requests/RenewSubscriptionRequest.php`

### **Routes:**
1. ✅ `routes/api.php` (محدث)

### **Documentation:**
1. ✅ `docs/OFFICE-SUBSCRIPTION-RENEWAL-API.md` (توثيق كامل)
2. ✅ `docs/SUBSCRIPTION-RENEWAL-SUMMARY.md` (هذا الملف)

---

## 🔥 API طلب التجديد - التفاصيل المهمة

### **Endpoint:**
```
POST /api/office/subscription/renew
```

### **Body (form-data):**

| الحقل | النوع | مطلوب | القيم المسموحة | ملاحظات |
|------|------|-------|----------------|---------|
| `plan_id` | integer | ✅ | من جدول plans | رقم الباقة |
| `billing_period` | string | ✅ | `monthly`, `quarterly`, `semi_annual`, `annual` | فترة الفوترة |
| `payment_method` | string | ✅ | `cash`, `bank_transfer` | طريقة الدفع |
| `payment_proof` | file | ✅ | jpeg, png, jpg, pdf (max 5MB) | إيصال الدفع |
| `notes` | string | ❌ | max 500 حرف | ملاحظات اختيارية |

### **مثال Postman:**
```
POST {{base_url}}/api/office/subscription/renew

Headers:
  Authorization: Bearer {token}
  Content-Type: multipart/form-data

Body (form-data):
  plan_id: 2
  billing_period: monthly
  payment_method: bank_transfer
  payment_proof: [اختر ملف صورة أو PDF]
  notes: تجديد الاشتراك الشهري
```

---

## 🔄 كيف يعمل النظام؟

### **التجديد المبكر:**
```
الاشتراك الحالي: 1 مايو → 31 مايو (نشط)
المكتب يجدد في: 14 مايو
النتيجة: الاشتراك الجديد يبدأ من 1 يونيو ✅
```

### **اشتراك جديد:**
```
لا يوجد اشتراك نشط
المكتب يشترك في: 14 مايو
النتيجة: الاشتراك يبدأ فوراً بعد الموافقة ✅
```

---

## ✅ Validation Rules:

```php
'plan_id' => 'required|integer|exists:plans,id'
'billing_period' => 'required|in:monthly,quarterly,semi_annual,annual'
'payment_method' => 'required|in:cash,bank_transfer'
'payment_proof' => 'required|image|mimes:jpeg,png,jpg,pdf|max:5120' // 5MB
'notes' => 'nullable|string|max:500'
```

---

## 🔐 الصلاحيات:

- **عرض الباقات:** الجميع ✅
- **عرض الاشتراك الحالي:** الجميع ✅
- **طلب تجديد:** صاحب المكتب فقط ⚠️
- **عرض المدفوعات:** الجميع ✅

---

## 📊 Response Examples:

### **نجاح (تجديد مبكر):**
```json
{
  "success": true,
  "message": "تم إرسال طلب تجديد بنجاح. في انتظار موافقة الإدارة",
  "data": {
    "payment": {
      "id": 15,
      "amount": 50000,
      "payment_status": "pending"
    },
    "subscription": {
      "id": 8,
      "start_date": "2026-06-01",
      "end_date": "2026-06-30",
      "status": "pending"
    },
    "current_subscription": {
      "ends_at": "2026-05-31",
      "days_remaining": 17
    },
    "message_details": {
      "type": "renewal",
      "info": "اشتراكك الحالي ينتهي في 2026-05-31. الاشتراك الجديد سيبدأ تلقائياً من 2026-06-01"
    }
  }
}
```

### **خطأ (طلب معلق موجود):**
```json
{
  "success": false,
  "message": "لديك طلب اشتراك معلق بالفعل. يرجى انتظار موافقة الإدارة أو إلغاء الطلب الحالي"
}
```

### **خطأ (ليس صاحب المكتب):**
```json
{
  "success": false,
  "message": "فقط صاحب المكتب يستطيع طلب تجديد الاشتراك"
}
```

---

## 🧪 الاختبار:

### **1. عرض الباقات:**
```
GET {{base_url}}/api/office/plans
```

### **2. طلب تجديد:**
```
POST {{base_url}}/api/office/subscription/renew
Body: form-data (انظر الأعلى)
```

### **3. عرض المدفوعات:**
```
GET {{base_url}}/api/office/payments
GET {{base_url}}/api/office/payments?status=pending
GET {{base_url}}/api/office/payments/15
GET {{base_url}}/api/office/payments/stats
```

---

## ⚠️ ملاحظات مهمة للمبرمج:

1. **Content-Type:** يجب أن يكون `multipart/form-data` لأن هناك ملف
2. **payment_proof:** يجب أن يكون ملف (صورة أو PDF)
3. **Authorization:** Token مطلوب في جميع الطلبات
4. **فقط صاحب المكتب:** يستطيع طلب التجديد (التحقق من `isOwner()`)
5. **طلب واحد فقط:** لا يمكن إرسال طلب جديد إذا يوجد طلب معلق

---

## 📱 للتطبيق (Mobile):

### **خطوات التجديد:**
```
1. عرض الباقات (GET /plans)
2. المستخدم يختار باقة
3. المستخدم يختار فترة الفوترة
4. المستخدم يختار طريقة الدفع
5. المستخدم يرفع إيصال الدفع
6. إرسال الطلب (POST /subscription/renew)
7. عرض رسالة النجاح مع التفاصيل
```

---

**التاريخ:** 2026-05-14  
**الحالة:** ✅ جاهز للاستخدام
