# إصلاح مشكلة Validation في Update Requests
## Validation Fix for Update Requests

## 🐛 المشكلة

عند تعديل أي سجل (مكتب، باقة، نوع عقار، نوع عرض)، كان يظهر خطأ SQL:
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'name:"\u0645\u0643\u062a\u0628..."' in 'where clause'
```

## 🔍 السبب

في Laravel، عند استخدام Route Model Binding، الـ `$this->route('parameter')` يرجع:
- **الـ Model كامل** (object) - إذا كان Route Model Binding مفعّل
- **الـ ID فقط** (integer/string) - إذا لم يكن مفعّل

المشكلة كانت في الـ validation rules:
```php
// ❌ خطأ - يمرر الـ model كامل
$officeId = $this->route('office');
'email' => 'required|email|unique:offices,email,' . $officeId
```

عندما يكون `$officeId` هو الـ model كامل، Laravel يحاول تحويله لـ string ويضعه في الـ SQL query مباشرة!

## ✅ الحل

التحقق من نوع المتغير واستخراج الـ ID:
```php
// ✅ صحيح - يستخرج الـ ID من الـ model
$office = $this->route('office');
$officeId = is_object($office) ? $office->id : $office;
'email' => 'required|email|unique:offices,email,' . $officeId
```

## 📝 الملفات المصلحة

1. ✅ `UpdateOfficeRequest.php`
2. ✅ `UpdateOfferTypeRequest.php`
3. ✅ `UpdatePropertyTypeRequest.php`
4. ✅ `UpdatePlanRequest.php`

## 🔧 الكود المطبق

### قبل:
```php
public function rules(): array
{
    $officeId = $this->route('office');
    
    return [
        'email' => 'required|email|unique:offices,email,' . $officeId,
        // ...
    ];
}
```

### بعد:
```php
public function rules(): array
{
    $office = $this->route('office');
    $officeId = is_object($office) ? $office->id : $office;
    
    return [
        'email' => 'required|email|unique:offices,email,' . $officeId,
        // ...
    ];
}
```

## 📚 ملاحظات

### UpdateUserRequest
كان مصلحاً مسبقاً بطريقة مختلفة:
```php
$userId = optional($this->route('user'))->id ?? $this->route('user');
```

### UpdateRoleRequest
كان مصلحاً مسبقاً:
```php
$role = $this->route('role');
$roleId = is_object($role) ? $role->getKey() : $role;
```

## ✅ الاختبار

الآن يمكن تعديل:
- ✅ المكاتب
- ✅ الباقات
- ✅ أنواع العقارات
- ✅ أنواع العروض

بدون أي أخطاء SQL!
