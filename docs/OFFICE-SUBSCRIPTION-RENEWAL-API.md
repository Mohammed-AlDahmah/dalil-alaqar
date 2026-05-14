# 📘 API نظام الاشتراكات والتجديد للمكاتب

## 🎯 نظرة عامة

هذا النظام يسمح للمكاتب بـ:
- ✅ عرض الباقات المتاحة
- ✅ طلب اشتراك جديد أو تجديد
- ✅ عرض سجل المدفوعات
- ✅ متابعة حالة الطلبات

---

## 🔐 المصادقة

جميع الـ APIs تحتاج Token:
```
Authorization: Bearer {token}
```

---

## 📋 1. عرض الباقات المتاحة

### **GET** `/api/office/plans`

**الوصف:** عرض جميع الباقات النشطة والمتاحة للاشتراك

**Headers:**
```
Authorization: Bearer {token}
```

**Response 200:**
```json
{
  "success": true,
  "message": "تم جلب الباقات بنجاح",
  "data": [
    {
      "id": 1,
      "name": "مجاني",
      "slug": "free",
      "description": "باقة مجانية للتجربة",
      "prices": {
        "monthly": null,
        "quarterly": null,
        "semi_annual": null,
        "annual": null
      },
      "limits": {
        "max_properties": 5,
        "max_employees": 1,
        "is_unlimited_properties": false,
        "is_unlimited_employees": false
      },
      "features": ["ميزة 1", "ميزة 2"],
      "priority_level": 1,
      "trial_days": 0,
      "has_trial": false
    },
    {
      "id": 2,
      "name": "أساسي",
      "slug": "basic",
      "description": "باقة أساسية للمكاتب الصغيرة",
      "prices": {
        "monthly": 50000,
        "quarterly": 135000,
        "semi_annual": 255000,
        "annual": 480000
      },
      "limits": {
        "max_properties": 50,
        "max_employees": 3,
        "is_unlimited_properties": false,
        "is_unlimited_employees": false
      },
      "features": ["ميزة 1", "ميزة 2", "ميزة 3"],
      "priority_level": 3,
      "trial_days": 7,
      "has_trial": true
    }
  ]
}
```

---

## 📋 2. عرض تفاصيل باقة محددة

### **GET** `/api/office/plans/{id}`

**الوصف:** عرض تفاصيل باقة معينة

**Headers:**
```
Authorization: Bearer {token}
```

**Response 200:**
```json
{
  "success": true,
  "message": "تم جلب تفاصيل الباقة بنجاح",
  "data": {
    "id": 2,
    "name": "أساسي",
    "slug": "basic",
    "description": "باقة أساسية للمكاتب الصغيرة",
    "prices": {
      "monthly": 50000,
      "quarterly": 135000,
      "semi_annual": 255000,
      "annual": 480000
    },
    "limits": {
      "max_properties": 50,
      "max_employees": 3,
      "is_unlimited_properties": false,
      "is_unlimited_employees": false
    },
    "features": ["ميزة 1", "ميزة 2", "ميزة 3"],
    "priority_level": 3,
    "trial_days": 7,
    "has_trial": true,
    "created_at": "2026-05-01 10:00:00"
  }
}
```

---

## 📋 3. عرض الاشتراك الحالي

### **GET** `/api/office/subscription`

**الوصف:** عرض تفاصيل الاشتراك النشط الحالي

**Headers:**
```
Authorization: Bearer {token}
```

**Response 200:**
```json
{
  "success": true,
  "data": {
    "subscription": {
      "id": 5,
      "plan_name": "أساسي",
      "plan_slug": "basic",
      "billing_period": "monthly",
      "status": "active",
      "start_date": "2026-05-01",
      "end_date": "2026-05-31",
      "days_remaining": 17,
      "is_expiring_soon": false,
      "is_active": true,
      "is_expired": false,
      "is_on_trial": false
    },
    "plan": {
      "name": "أساسي",
      "description": "باقة أساسية للمكاتب الصغيرة",
      "priority_level": 3,
      "features": ["ميزة 1", "ميزة 2"]
    },
    "limits": {
      "max_properties": 50,
      "used_properties": 12,
      "remaining_properties": 38,
      "can_add_more": true
    },
    "office": {
      "name": "مكتب العقارات الذهبية",
      "email": "office@example.com",
      "phone": "777123456",
      "status": "active"
    }
  }
}
```

---

## 📋 4. طلب تجديد أو اشتراك جديد ⭐

### **POST** `/api/office/subscription/renew`

**الوصف:** طلب تجديد الاشتراك أو اشتراك جديد (فقط صاحب المكتب)

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Body (form-data):**

| الحقل | النوع | مطلوب | الوصف | القيم المسموحة |
|------|------|-------|-------|----------------|
| `plan_id` | integer | ✅ نعم | رقم الباقة | من جدول plans |
| `billing_period` | string | ✅ نعم | فترة الفوترة | `monthly`, `quarterly`, `semi_annual`, `annual` |
| `payment_method` | string | ✅ نعم | طريقة الدفع | `cash`, `bank_transfer` |
| `payment_proof` | file | ✅ نعم | إيصال الدفع | صورة أو PDF (max 5MB) |
| `notes` | string | ❌ لا | ملاحظات إضافية | نص (max 500 حرف) |

**مثال (Postman):**
```
POST {{base_url}}/api/office/subscription/renew

Headers:
  Authorization: Bearer {token}
  
Body (form-data):
  plan_id: 2
  billing_period: monthly
  payment_method: bank_transfer
  payment_proof: [اختر ملف]
  notes: تجديد الاشتراك الشهري
```

**Response 201 (تجديد مبكر):**
```json
{
  "success": true,
  "message": "تم إرسال طلب تجديد بنجاح. في انتظار موافقة الإدارة",
  "data": {
    "payment": {
      "id": 15,
      "amount": 50000,
      "payment_method": "bank_transfer",
      "payment_status": "pending",
      "payment_date": "2026-05-14 10:30:00",
      "payment_proof_url": "http://localhost/storage/payments/proofs/xyz123.jpg"
    },
    "subscription": {
      "id": 8,
      "plan_name": "أساسي",
      "billing_period": "monthly",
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

**Response 201 (اشتراك جديد):**
```json
{
  "success": true,
  "message": "تم إرسال طلب اشتراك جديد بنجاح. في انتظار موافقة الإدارة",
  "data": {
    "payment": {
      "id": 16,
      "amount": 50000,
      "payment_method": "bank_transfer",
      "payment_status": "pending",
      "payment_date": "2026-05-14 10:30:00",
      "payment_proof_url": "http://localhost/storage/payments/proofs/abc456.jpg"
    },
    "subscription": {
      "id": 9,
      "plan_name": "أساسي",
      "billing_period": "monthly",
      "start_date": "2026-05-14",
      "end_date": "2026-06-13",
      "status": "pending"
    },
    "current_subscription": null,
    "message_details": {
      "type": "new",
      "info": "الاشتراك الجديد سيبدأ فوراً بعد موافقة الإدارة من 2026-05-14"
    }
  }
}
```

**Response 400 (طلب معلق موجود):**
```json
{
  "success": false,
  "message": "لديك طلب اشتراك معلق بالفعل. يرجى انتظار موافقة الإدارة أو إلغاء الطلب الحالي"
}
```

**Response 403 (ليس صاحب المكتب):**
```json
{
  "success": false,
  "message": "فقط صاحب المكتب يستطيع طلب تجديد الاشتراك"
}
```

**Response 422 (خطأ في البيانات):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "plan_id": ["الباقة مطلوبة"],
    "billing_period": ["فترة الفوترة غير صحيحة"],
    "payment_proof": ["إيصال الدفع مطلوب"]
  }
}
```

---

## 📋 5. عرض سجل المدفوعات

### **GET** `/api/office/payments`

**الوصف:** عرض جميع المدفوعات الخاصة بالمكتب

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `per_page` (optional): عدد العناصر في الصفحة (default: 15)
- `status` (optional): فلترة حسب الحالة (`pending`, `confirmed`, `rejected`)
- `page` (optional): رقم الصفحة

**مثال:**
```
GET {{base_url}}/api/office/payments?per_page=10&status=pending&page=1
```

**Response 200:**
```json
{
  "success": true,
  "message": "تم جلب سجل المدفوعات بنجاح",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 15,
        "plan_name": "أساسي",
        "billing_period": "monthly",
        "billing_period_ar": "شهري",
        "amount": 50000,
        "payment_method": "bank_transfer",
        "payment_method_ar": "تحويل بنكي",
        "payment_status": "pending",
        "payment_status_ar": "معلق",
        "payment_date": "2026-05-14 10:30:00",
        "payment_proof_url": "http://localhost/storage/payments/proofs/xyz123.jpg",
        "confirmed_at": null,
        "rejection_reason": null,
        "subscription_id": 8,
        "created_at": "2026-05-14 10:30:00"
      },
      {
        "id": 14,
        "plan_name": "أساسي",
        "billing_period": "monthly",
        "billing_period_ar": "شهري",
        "amount": 50000,
        "payment_method": "bank_transfer",
        "payment_method_ar": "تحويل بنكي",
        "payment_status": "confirmed",
        "payment_status_ar": "مؤكد",
        "payment_date": "2026-05-01 09:00:00",
        "payment_proof_url": "http://localhost/storage/payments/proofs/abc456.jpg",
        "confirmed_at": "2026-05-01 10:00:00",
        "rejection_reason": null,
        "subscription_id": 7,
        "created_at": "2026-05-01 09:00:00"
      }
    ],
    "per_page": 10,
    "total": 5,
    "last_page": 1
  }
}
```

---

## 📋 6. عرض تفاصيل دفعة محددة

### **GET** `/api/office/payments/{id}`

**الوصف:** عرض تفاصيل دفعة معينة

**Headers:**
```
Authorization: Bearer {token}
```

**Response 200:**
```json
{
  "success": true,
  "message": "تم جلب تفاصيل الدفعة بنجاح",
  "data": {
    "id": 15,
    "plan": {
      "id": 2,
      "name": "أساسي",
      "description": "باقة أساسية للمكاتب الصغيرة"
    },
    "billing_period": "monthly",
    "billing_period_ar": "شهري",
    "amount": 50000,
    "payment_method": "bank_transfer",
    "payment_method_ar": "تحويل بنكي",
    "payment_date": "2026-05-14 10:30:00",
    "payment_proof_url": "http://localhost/storage/payments/proofs/xyz123.jpg",
    "payment_status": "pending",
    "payment_status_ar": "معلق",
    "confirmed_by": null,
    "confirmed_at": null,
    "rejection_reason": null,
    "subscription": {
      "id": 8,
      "start_date": "2026-06-01",
      "end_date": "2026-06-30",
      "status": "pending"
    },
    "created_at": "2026-05-14 10:30:00",
    "updated_at": "2026-05-14 10:30:00"
  }
}
```

---

## 📋 7. إحصائيات المدفوعات

### **GET** `/api/office/payments/stats`

**الوصف:** عرض إحصائيات المدفوعات

**Headers:**
```
Authorization: Bearer {token}
```

**Response 200:**
```json
{
  "success": true,
  "data": {
    "total": 5,
    "pending": 1,
    "confirmed": 3,
    "rejected": 1,
    "total_amount_paid": 150000
  }
}
```

---

## 🔄 سير العمل (Workflow)

### **السيناريو 1: تجديد مبكر**

```
1️⃣ المكتب لديه اشتراك نشط (ينتهي في 31 مايو)
2️⃣ المكتب يطلب تجديد في 14 مايو
3️⃣ النظام ينشئ:
   - Payment (pending)
   - Subscription (pending) - يبدأ من 1 يونيو
4️⃣ الإدارة توافق على الدفعة
5️⃣ النظام يفعل الاشتراك الجديد تلقائياً في 1 يونيو
```

### **السيناريو 2: اشتراك جديد**

```
1️⃣ المكتب ليس لديه اشتراك نشط
2️⃣ المكتب يطلب اشتراك جديد
3️⃣ النظام ينشئ:
   - Payment (pending)
   - Subscription (pending) - يبدأ فوراً
4️⃣ الإدارة توافق على الدفعة
5️⃣ النظام يفعل الاشتراك فوراً
```

---

## ⚠️ ملاحظات مهمة

1. **فقط صاحب المكتب** يستطيع طلب التجديد
2. **لا يمكن** إرسال طلب جديد إذا يوجد طلب معلق
3. **التجديد المبكر** مسموح - الاشتراك الجديد يبدأ بعد انتهاء الحالي
4. **إيصال الدفع** مطلوب دائماً (صورة أو PDF، max 5MB)
5. **الاشتراك يبقى pending** حتى توافق الإدارة

---

## 🎯 الخلاصة

| API | الوصف | من يستطيع؟ |
|-----|-------|------------|
| `GET /plans` | عرض الباقات | الجميع |
| `GET /plans/{id}` | تفاصيل باقة | الجميع |
| `GET /subscription` | الاشتراك الحالي | الجميع |
| `POST /subscription/renew` | طلب تجديد | صاحب المكتب فقط |
| `GET /payments` | سجل المدفوعات | الجميع |
| `GET /payments/{id}` | تفاصيل دفعة | الجميع |
| `GET /payments/stats` | إحصائيات | الجميع |

---

**التاريخ:** 2026-05-14  
**الإصدار:** 1.0  
**الحالة:** ✅ جاهز للاستخدام
