# إعادة تنظيم Postman Collection

## 📋 التنظيم الحالي (قبل)

```
1. Public APIs (بدون مصادقة)
   ├─ 1.1 Get Governorates
   ├─ 1.2 Get Districts
   ├─ 1.3 Get Neighborhoods
   ├─ 1.4 Get Property Types
   └─ 1.5 Get Offer Types

2. Authentication (تسجيل الدخول)
3. Subscription
4. Profile
5. Office Info
6. Dashboard
7. Employees
8. Properties
9. Property Images
```

**المشكلة:**
- Public APIs في البداية، لكن باقي التطبيق يحتاج مصادقة
- Public APIs منفصلة عن Properties رغم أنها مرتبطة به

---

## ✅ التنظيم الجديد (المقترح)

```
1. Authentication (تسجيل الدخول) ← البداية دائماً
   ├─ 1.1 Login
   ├─ 1.2 Logout
   ├─ 1.3 Get Current User
   ├─ 1.4 Change Password
   ├─ 1.5 Forgot Password
   └─ 1.6 Reset Password

2. Properties (العقارات)
   │
   ├─ 📂 Public Data (بدون مصادقة) ← في البداية
   │  ├─ 2.1 Get Property Types
   │  ├─ 2.2 Get Offer Types
   │  ├─ 2.3 Get Governorates
   │  ├─ 2.4 Get Districts by Governorate
   │  └─ 2.5 Get Neighborhoods by District
   │
   ├─ 📂 Property Management (يحتاج مصادقة)
   │  ├─ 2.6 Get Properties
   │  ├─ 2.7 Create Property
   │  ├─ 2.8 Create Property (Full Example)
   │  ├─ 2.9 Get Property Stats
   │  ├─ 2.10 Get Property Details
   │  ├─ 2.11 Update Property
   │  ├─ 2.12 Delete Property
   │  └─ 2.13 Update Property Status
   │
   └─ 📂 Property Images (يحتاج مصادقة)
      ├─ 2.14 Get Property Images
      ├─ 2.15 Upload Single Image
      ├─ 2.16 Upload Multiple Images
      ├─ 2.17 Set Primary Image
      ├─ 2.18 Delete Image
      └─ 2.19 Reorder Images

3. Employees (الموظفين)
4. Office Info (معلومات المكتب)
5. Profile (الملف الشخصي)
6. Subscription (الاشتراك)
7. Dashboard (لوحة التحكم)
```

---

## 🎯 الفوائد

### 1. **ترتيب منطقي**
```
Authentication → Properties (Public → Management → Images) → Others
```

### 2. **سهولة الاستخدام**
- المبرمج يبدأ بـ Authentication
- ثم يجد كل ما يخص Properties في مكان واحد
- Public APIs في بداية Properties (واضح أنها للتحضير)

### 3. **تنظيم أفضل**
- كل ما يخص العقارات في قسم واحد
- Public APIs داخل Properties (مش منفصلة)
- واضح أن Public APIs بدون مصادقة

---

## 📝 الوصف الجديد للـ Collection

```
مجموعة كاملة لاختبار API المكاتب العقارية

الإصدار: v2.2
التاريخ: 13 مايو 2026

📌 الترتيب الصحيح للاستخدام:

1️⃣ Authentication → سجل دخول واحصل على Token

2️⃣ Properties → Public Data (بدون مصادقة)
   - احصل على أنواع العقارات (Property Types)
   - احصل على أنواع العروض (Offer Types)
   - احصل على المحافظات والمديريات والأحياء

3️⃣ Properties → Property Management (يحتاج Token)
   - الآن يمكنك إنشاء عقار بالقيم الصحيحة
   - إدارة العقارات (عرض، تعديل، حذف)

4️⃣ Properties → Property Images (يحتاج Token)
   - رفع صور للعقار
   - إدارة الصور (ترتيب، حذف، تعيين رئيسية)

5️⃣ باقي الأقسام (Employees, Office, Profile, إلخ)

⚠️ ملاحظة مهمة:
- معلومات الاتصال (الاسم، الهاتف، الواتساب) تأتي تلقائياً من المكتب
- لا ترسل contact_name, contact_phone, contact_whatsapp عند إنشاء عقار
```

---

## 🔄 خطوات التطبيق

### الطريقة اليدوية (في Postman):

1. **افتح Postman**
2. **اسحب وأسقط** الـ folders لإعادة ترتيبها:
   - Authentication → في الأعلى
   - Properties → بعد Authentication
   - داخل Properties: أنشئ 3 sub-folders:
     - Public Data
     - Property Management  
     - Property Images
3. **انقل الـ requests** للـ folders الصحيحة
4. **Export** الـ Collection الجديد

### الطريقة الآلية (تعديل JSON):

سأنشئ ملف JSON جديد منظم ✅

---

## 📊 مقارنة

| الميزة | قبل | بعد |
|-------|-----|-----|
| **ترتيب منطقي** | ❌ Public APIs في البداية | ✅ Authentication أولاً |
| **تنظيم Properties** | ❌ منفصل عن Public APIs | ✅ كل شيء في مكان واحد |
| **سهولة الفهم** | ⚠️ متوسط | ✅ ممتاز |
| **Workflow واضح** | ⚠️ يحتاج شرح | ✅ واضح من التنظيم |

---

## 🎓 للمبرمج الجديد

### قبل التنظيم:
```
"وين أبدأ؟ 🤔"
"ليش Public APIs في البداية؟"
"كيف أنشئ عقار؟"
```

### بعد التنظيم:
```
1. Authentication ← واضح أبدأ هنا ✅
2. Properties → Public Data ← أحصل على القيم ✅
3. Properties → Create Property ← أنشئ العقار ✅
```

---

## 🚀 الخطوة التالية

سأنشئ ملف Postman Collection جديد منظم حسب هذا التصميم.

هل توافق على هذا التنظيم؟ ✅
