# 🧪 دليل اختبار APIs - خطوة بخطوة

**التاريخ:** 12 مايو 2026  
**الهدف:** اختبار جميع الـ APIs الجديدة (15 endpoint)

---

## 📋 المتطلبات قبل البدء

### 1. تشغيل الخادم
```bash
# في Terminal:
cd d:\مشروع العقارات\aqar-system
php artisan serve
```

**النتيجة المتوقعة:**
```
Starting Laravel development server: http://127.0.0.1:8000
```

---

### 2. التأكد من وجود بيانات اختبار

```bash
# تشغيل Seeders (إذا لم تكن موجودة):
php artisan db:seed --class=GovernorateSeeder
php artisan db:seed --class=DistrictSeeder
php artisan db:seed --class=NeighborhoodSeeder
php artisan db:seed --class=PropertyTypeSeeder
php artisan db:seed --class=OfferTypeSeeder
php artisan db:seed --class=PlanSeeder
```

---

### 3. إنشاء مكتب واشتراك للاختبار

```bash
php artisan tinker
```

**في Tinker:**
```php
// 1. إنشاء مكتب
$office = App\Models\Office::create([
    'name' => 'مكتب الاختبار',
    'slug' => 'test-office',
    'email' => 'test@office.com',
    'phone' => '777123456',
    'governorate_id' => 1,
    'status' => 'active',
]);

// 2. إنشاء صاحب المكتب
$owner = App\Models\User::create([
    'name' => 'صاحب المكتب',
    'email' => 'owner@test.com',
    'password' => bcrypt('password'),
    'phone_number' => '777123456',
    'user_type' => 'office_owner',
    'office_id' => $office->id,
    'role' => 'owner',
    'is_active' => true,
]);

// 3. إنشاء باقة واشتراك
$plan = App\Models\Plan::where('slug', 'professional')->first();

$subscription = App\Models\Subscription::create([
    'office_id' => $office->id,
    'plan_id' => $plan->id,
    'billing_period' => 'monthly',
    'start_date' => now(),
    'end_date' => now()->addMonth(),
    'status' => 'active',
]);

// 4. تحديث معلومات المكتب
$office->update([
    'subscription_type' => $plan->name,
    'subscription_start_date' => now(),
    'subscription_end_date' => now()->addMonth(),
    'max_properties' => $plan->max_properties,
]);

echo "✅ تم إنشاء المكتب والاشتراك بنجاح!\n";
echo "Email: owner@test.com\n";
echo "Password: password\n";
```

---

## 🔧 أدوات الاختبار

### الخيار 1: Postman (موصى به)
1. تحميل Postman: https://www.postman.com/downloads/
2. تثبيت البرنامج
3. فتح Postman

### الخيار 2: Thunder Client (VS Code Extension)
1. فتح VS Code
2. Extensions → البحث عن "Thunder Client"
3. تثبيت الإضافة

### الخيار 3: cURL (من Terminal)
- متوفر افتراضياً في Windows/Linux/Mac

---

## 🧪 الاختبار - خطوة بخطوة

---

## 1️⃣ اختبار API البيانات العامة (بدون Token)

### 1.1 عرض جميع المحافظات

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/public/governorates
Headers: 
  Content-Type: application/json
```

**cURL:**
```bash
curl -X GET http://127.0.0.1:8000/api/public/governorates
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "صنعاء",
      "name_en": "Sana'a"
    },
    ...
  ]
}
```

✅ **اختبار ناجح إذا:** رأيت قائمة المحافظات

---

### 1.2 عرض المديريات

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/public/governorates/1/districts
```

**cURL:**
```bash
curl -X GET http://127.0.0.1:8000/api/public/governorates/1/districts
```

✅ **اختبار ناجح إذا:** رأيت قائمة المديريات

---

### 1.3 عرض الأحياء

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/public/districts/1/neighborhoods
```

✅ **اختبار ناجح إذا:** رأيت قائمة الأحياء

---

### 1.4 عرض أنواع العقارات

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/public/property-types
```

✅ **اختبار ناجح إذا:** رأيت قائمة أنواع العقارات (شقة، فيلا، إلخ)

---

### 1.5 عرض أنواع العروض

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/public/offer-types
```

✅ **اختبار ناجح إذا:** رأيت قائمة أنواع العروض (للبيع، للإيجار)

---

## 2️⃣ الحصول على Token (تسجيل الدخول)

### 2.1 تسجيل الدخول

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/login
Headers:
  Content-Type: application/json
Body (raw JSON):
{
  "email": "owner@test.com",
  "password": "password"
}
```

**cURL:**
```bash
curl -X POST http://127.0.0.1:8000/api/office/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"owner@test.com\",\"password\":\"password\"}"
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تسجيل الدخول بنجاح",
  "data": {
    "user": {...},
    "office": {...},
    "token": "1|abc123xyz..."
  }
}
```

✅ **اختبار ناجح إذا:** حصلت على Token

**⚠️ مهم جداً:** احفظ الـ Token - ستحتاجه في جميع الطلبات التالية!

---

## 3️⃣ اختبار API تغيير كلمة المرور

### 3.1 تغيير كلمة المرور

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/change-password
Headers:
  Content-Type: application/json
  Authorization: Bearer {YOUR_TOKEN_HERE}
Body (raw JSON):
{
  "current_password": "password",
  "new_password": "newpassword123",
  "new_password_confirmation": "newpassword123"
}
```

**cURL:**
```bash
curl -X POST http://127.0.0.1:8000/api/office/change-password \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d "{\"current_password\":\"password\",\"new_password\":\"newpassword123\",\"new_password_confirmation\":\"newpassword123\"}"
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تغيير كلمة المرور بنجاح"
}
```

✅ **اختبار ناجح إذا:** تم تغيير كلمة المرور

**⚠️ ملاحظة:** بعد تغيير كلمة المرور، سيتم حذف جميع الـ Tokens. يجب تسجيل الدخول مرة أخرى!

---

### 3.2 تسجيل الدخول بكلمة المرور الجديدة

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/login
Body:
{
  "email": "owner@test.com",
  "password": "newpassword123"
}
```

✅ **اختبار ناجح إذا:** تم تسجيل الدخول بنجاح

**احفظ الـ Token الجديد!**

---

### 3.3 نسيت كلمة المرور

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/forgot-password
Headers:
  Content-Type: application/json
Body:
{
  "email": "owner@test.com"
}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني"
}
```

✅ **اختبار ناجح إذا:** رأيت الرسالة

**⚠️ للحصول على Token:** افتح `storage/logs/laravel.log` وابحث عن "Password reset token"

---

### 3.4 إعادة تعيين كلمة المرور

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/reset-password
Body:
{
  "email": "owner@test.com",
  "token": "TOKEN_FROM_LOG",
  "password": "password",
  "password_confirmation": "password"
}
```

✅ **اختبار ناجح إذا:** تم إعادة تعيين كلمة المرور

---

## 4️⃣ اختبار API معلومات الاشتراك

### 4.1 عرض معلومات الاشتراك

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/office/subscription
Headers:
  Authorization: Bearer {YOUR_TOKEN}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "data": {
    "subscription": {
      "plan_name": "احترافي",
      "status": "active",
      "days_remaining": 30,
      ...
    },
    "limits": {
      "max_properties": 200,
      "used_properties": 0,
      "can_add_more": true
    }
  }
}
```

✅ **اختبار ناجح إذا:** رأيت معلومات الاشتراك

---

## 5️⃣ اختبار API الملف الشخصي

### 5.1 تحديث الملف الشخصي

**Postman:**
```
Method: PUT
URL: http://127.0.0.1:8000/api/office/profile
Headers:
  Content-Type: application/json
  Authorization: Bearer {YOUR_TOKEN}
Body:
{
  "name": "أحمد محمد المحدث",
  "phone_number": "777999888",
  "whatsapp_number": "777999888"
}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تحديث الملف الشخصي بنجاح",
  "data": {
    "name": "أحمد محمد المحدث",
    "phone_number": "777999888",
    ...
  }
}
```

✅ **اختبار ناجح إذا:** تم تحديث البيانات

---

### 5.2 رفع صورة شخصية

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/profile/avatar
Headers:
  Authorization: Bearer {YOUR_TOKEN}
Body (form-data):
  avatar: [اختر صورة من جهازك]
```

**الخطوات في Postman:**
1. اختر Body
2. اختر form-data
3. Key: `avatar` (اختر File من القائمة المنسدلة)
4. Value: اختر صورة من جهازك (jpeg/png/jpg، حد أقصى 2MB)

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم رفع الصورة الشخصية بنجاح",
  "data": {
    "avatar": "avatars/abc123.jpg",
    "avatar_url": "http://127.0.0.1:8000/storage/avatars/abc123.jpg"
  }
}
```

✅ **اختبار ناجح إذا:** تم رفع الصورة

---

## 6️⃣ اختبار API معلومات المكتب

### 6.1 تحديث معلومات المكتب

**Postman:**
```
Method: PUT
URL: http://127.0.0.1:8000/api/office/office
Headers:
  Content-Type: application/json
  Authorization: Bearer {YOUR_TOKEN}
Body:
{
  "phone": "777111222",
  "whatsapp_number": "777111222",
  "email": "newemail@office.com",
  "website": "https://example.com",
  "facebook": "https://facebook.com/office",
  "description": "مكتب عقاري متخصص في بيع وإيجار العقارات",
  "address": "شارع الزبيري، صنعاء"
}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تحديث معلومات المكتب بنجاح",
  "data": {
    "phone": "777111222",
    "email": "newemail@office.com",
    ...
  }
}
```

✅ **اختبار ناجح إذا:** تم تحديث معلومات المكتب

**⚠️ ملاحظة:** فقط صاحب المكتب يستطيع التحديث!

---

### 6.2 رفع شعار المكتب

**Postman:**
```
Method: POST
URL: http://127.0.0.1:8000/api/office/office/logo
Headers:
  Authorization: Bearer {YOUR_TOKEN}
Body (form-data):
  logo: [اختر صورة من جهازك]
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم رفع شعار المكتب بنجاح",
  "data": {
    "logo": "offices/logos/abc123.jpg",
    "logo_url": "http://127.0.0.1:8000/storage/offices/logos/abc123.jpg"
  }
}
```

✅ **اختبار ناجح إذا:** تم رفع الشعار

---

## 7️⃣ اختبار API Dashboard

### 7.1 عرض إحصائيات Dashboard

**Postman:**
```
Method: GET
URL: http://127.0.0.1:8000/api/office/dashboard
Headers:
  Authorization: Bearer {YOUR_TOKEN}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "data": {
    "properties": {
      "total": 0,
      "available": 0,
      "this_month": 0
    },
    "employees": {
      "total": 0,
      "active": 0
    },
    "views": {
      "total": 0,
      "this_month": 0
    },
    "subscription": {
      "plan_name": "احترافي",
      "status": "active",
      "days_remaining": 30
    },
    "recent_properties": [],
    "top_viewed_properties": []
  }
}
```

✅ **اختبار ناجح إذا:** رأيت جميع الإحصائيات

---

## 🧪 اختبارات إضافية (اختيارية)

### اختبار الأمان

#### 1. محاولة الوصول بدون Token
```
Method: GET
URL: http://127.0.0.1:8000/api/office/subscription
Headers: (بدون Authorization)
```

**النتيجة المتوقعة:**
```json
{
  "message": "Unauthenticated."
}
```

✅ **اختبار ناجح إذا:** تم رفض الطلب

---

#### 2. محاولة الوصول بـ Token خاطئ
```
Method: GET
URL: http://127.0.0.1:8000/api/office/subscription
Headers:
  Authorization: Bearer WRONG_TOKEN
```

**النتيجة المتوقعة:**
```json
{
  "message": "Unauthenticated."
}
```

✅ **اختبار ناجح إذا:** تم رفض الطلب

---

#### 3. محاولة موظف تعديل معلومات المكتب

**أولاً: إنشاء موظف:**
```bash
php artisan tinker
```

```php
$office = App\Models\Office::first();
$employee = App\Models\User::create([
    'name' => 'موظف اختبار',
    'email' => 'employee@test.com',
    'password' => bcrypt('password'),
    'phone_number' => '777555444',
    'user_type' => 'office_employee',
    'office_id' => $office->id,
    'role' => 'employee',
    'is_active' => true,
]);
```

**ثانياً: تسجيل دخول الموظف:**
```
POST http://127.0.0.1:8000/api/office/login
Body:
{
  "email": "employee@test.com",
  "password": "password"
}
```

**ثالثاً: محاولة تعديل معلومات المكتب:**
```
PUT http://127.0.0.1:8000/api/office/office
Headers:
  Authorization: Bearer {EMPLOYEE_TOKEN}
Body:
{
  "phone": "777000000"
}
```

**النتيجة المتوقعة:**
```json
{
  "success": false,
  "message": "غير مصرح لك بتعديل معلومات المكتب"
}
```

✅ **اختبار ناجح إذا:** تم رفض الطلب

---

## ✅ قائمة التحقق النهائية

### APIs البيانات العامة (5):
- [ ] ✅ عرض المحافظات
- [ ] ✅ عرض المديريات
- [ ] ✅ عرض الأحياء
- [ ] ✅ عرض أنواع العقارات
- [ ] ✅ عرض أنواع العروض

### APIs تغيير كلمة المرور (3):
- [ ] ✅ تغيير كلمة المرور
- [ ] ✅ نسيت كلمة المرور
- [ ] ✅ إعادة تعيين كلمة المرور

### APIs معلومات الاشتراك (1):
- [ ] ✅ عرض معلومات الاشتراك

### APIs الملف الشخصي (2):
- [ ] ✅ تحديث الملف الشخصي
- [ ] ✅ رفع صورة شخصية

### APIs معلومات المكتب (2):
- [ ] ✅ تحديث معلومات المكتب
- [ ] ✅ رفع شعار المكتب

### APIs Dashboard (1):
- [ ] ✅ عرض إحصائيات Dashboard

### اختبارات الأمان (3):
- [ ] ✅ رفض الوصول بدون Token
- [ ] ✅ رفض الوصول بـ Token خاطئ
- [ ] ✅ رفض موظف من تعديل معلومات المكتب

---

## 🐛 حل المشاكل الشائعة

### المشكلة 1: "SQLSTATE[HY000] [2002] No connection"
**الحل:**
```bash
# تأكد من تشغيل MySQL
# تأكد من صحة بيانات الاتصال في .env
```

---

### المشكلة 2: "Route not found"
**الحل:**
```bash
# مسح الـ cache
php artisan route:clear
php artisan cache:clear
php artisan config:clear

# إعادة تشغيل الخادم
php artisan serve
```

---

### المشكلة 3: "Unauthenticated"
**الحل:**
- تأكد من إضافة Header: `Authorization: Bearer {TOKEN}`
- تأكد من صحة الـ Token
- تأكد من عدم انتهاء صلاحية الـ Token

---

### المشكلة 4: "The given data was invalid"
**الحل:**
- تحقق من صحة البيانات المرسلة
- تحقق من أن جميع الحقول المطلوبة موجودة
- تحقق من نوع البيانات (string, integer, boolean)

---

## 📊 النتيجة النهائية

إذا نجحت في جميع الاختبارات:
- ✅ **15 endpoint** تعمل بشكل صحيح
- ✅ **الأمان** يعمل بشكل صحيح
- ✅ **API جاهز** للاستخدام في تطبيق الموبايل

---

**تم بحمد الله! 🎉**

**API المكاتب جاهز ومختبر! 🚀**

