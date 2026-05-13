# اختبار رفع صور العقار 88

## الخطوات بالتفصيل

### 1️⃣ تسجيل الدخول
```bash
POST http://127.0.0.1:8000/api/office/login
Content-Type: application/json

{
  "email": "s@gmail.com",
  "password": "123456789"
}
```

**احفظ الـ token من الـ response!**

---

### 2️⃣ التحقق من تسجيل الدخول
```bash
GET http://127.0.0.1:8000/api/office/user
Authorization: Bearer YOUR_TOKEN_HERE
```

**تأكد من:**
- `office_id` = 10
- `office.name` = "مكتب شبوة"

---

### 3️⃣ عرض عقاراتك
```bash
GET http://127.0.0.1:8000/api/office/properties
Authorization: Bearer YOUR_TOKEN_HERE
```

**يجب أن ترى:**
- العقار 88: شقة للبيع في صنعاء
- العقار 89: شقة للبيع في شبوة

---

### 4️⃣ رفع صورة واحدة للعقار 88
```bash
POST http://127.0.0.1:8000/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: multipart/form-data

image: [اختر ملف صورة]
is_primary: true
```

---

### 5️⃣ رفع عدة صور للعقار 88
```bash
POST http://127.0.0.1:8000/api/office/properties/88/images/multiple
Authorization: Bearer YOUR_TOKEN_HERE
Content-Type: multipart/form-data

images[0]: [صورة 1]
images[1]: [صورة 2]
images[2]: [صورة 3]
```

---

## ⚠️ تأكد من:

1. **الـ URL صحيح:**
   - ✅ `/api/office/properties/88/images/multiple`
   - ❌ `/api/office/properties/1/images/multiple`

2. **الـ Token صحيح:**
   - احصل على token جديد من endpoint تسجيل الدخول
   - لا تستخدم token قديم أو منتهي

3. **الـ Authorization Header:**
   - يجب أن يكون: `Bearer YOUR_TOKEN`
   - لاحظ المسافة بين `Bearer` والـ token

4. **Content-Type:**
   - يجب أن يكون: `multipart/form-data`

5. **الصور:**
   - نوع الملف: jpeg, png, jpg, webp
   - الحجم: أقل من 5MB
   - عدد الصور: 1-10 صور

---

## 🐛 إذا استمرت المشكلة

### جرب هذا الأمر:
```bash
php check-property-access.php 88 s@gmail.com
```

**يجب أن يظهر:**
```
✅ يمكنك رفع صور لهذا العقار!
```

### إذا ظهر خطأ:
اتبع التعليمات التي يعرضها السكريبت
