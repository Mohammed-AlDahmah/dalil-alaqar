<?php

return [

    /*
    |--------------------------------------------------------------------------
    | ACL Master Config (Fixed Permissions / Dynamic Roles)
    |--------------------------------------------------------------------------
    |
    | - هذا الملف هو "مصدر الحقيقة" لتعريف الموارد (resources) وأفعالها (actions)
    |   وتسميات واجهتها (labels) بلغات متعددة.
    | - تُستخدم هذه البيانات في:
    |   1) Seeder: لمزامنة أذونات Spatie (permissions) إلى قاعدة البيانات.
    |   2) الواجهة (Vue/Inertia): لبناء جدول الاختيار وعناوين الموارد/الأفعال.
    | - الأدوار Roles ديناميكية في DB مع display_name مترجم (spatie/laravel-translatable).
    |
    */

    // اللغات المدعومة (اختياري للتوحيد في الواجهة)
    'locales' => ['en', 'ar'],

    // الحارس الافتراضي
    'guard' => 'web',

    // أفعال افتراضية يمكن استخدامها مستقبلًا لتقليل التكرار (غير مستخدمة الآن)
    'default_actions' => ['view', 'create', 'update', 'delete'],

    /*
    |--------------------------------------------------------------------------
    | Resources & Actions (ثابتة عبر الكود)
    |--------------------------------------------------------------------------
    | المفتاح = اسم المورد (kebab-case مفضل)
    | القيمة = مصفوفة الأفعال المسموحة لهذا المورد
    */
    'resources' => [
    'dashboard'    => ['view'],
    'areas'        => ['view', 'create', 'update', 'delete'],
    'districts'    => ['view', 'create', 'update', 'delete'],
    'governorates' => ['view', 'create', 'update', 'delete'],

    // backend management resources
    'users'        => ['view', 'create', 'update', 'delete'],
    'roles'        => ['view', 'create', 'update', 'delete'],
    'permissions'  => ['view'],
    'profile'      => ['view'],
    'activitylogs'  => ['view'],

    // Phase 1 - New resources
    'offices'       => ['view', 'create', 'update', 'delete', 'verify'],
    'subscriptions' => ['view', 'create', 'update', 'delete', 'activate', 'renew', 'cancel'],
    'payments'      => ['view', 'create', 'edit', 'confirm', 'reject'],
    'plans'         => ['view', 'create', 'update', 'delete'],
    'properties'    => ['view', 'update', 'delete'],
    'property-types'=> ['view', 'create', 'update', 'delete'],
    'offer-types'   => ['view', 'create', 'update', 'delete'],
    'reports'       => ['view'],

    // Phase 2 - New resources
    'currencies'     => ['view', 'create', 'update', 'delete'],
    'advertisements' => ['view', 'create', 'update', 'delete'],
    'promotions'     => ['view', 'create', 'update', 'delete'],

    // Phase 3 - Reviews, Complaints, Conversations
    'reviews'        => ['view', 'update'],
    'complaints'     => ['view', 'update'],
    'conversations'  => ['view', 'create'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resource Labels (واجهة المستخدم)
    |--------------------------------------------------------------------------
    | ترجمة أسماء الموارد للعرض فقط (لا تُخزن في DB).
    */
    'resource_labels' => [
    'dashboard'    => ['en' => 'Dashboard',          'ar' => 'لوحة التحكم'],
    'areas'        => ['en' => 'Areas',         'ar' => 'المناطق'],
    'districts'    => ['en' => 'Districts',     'ar' => 'المديريات'],
    'governorates' => ['en' => 'Governorates',  'ar' => 'المحافظات'],

    'users'        => ['en' => 'Users',         'ar' => 'المستخدمون'],
    'roles'        => ['en' => 'Roles',         'ar' => 'الأدوار'],
    'permissions'  => ['en' => 'Permissions',   'ar' => 'الصلاحيات'],
    'profile'      => ['en' => 'Profile',            'ar' => 'الملف الشخصي'],
    'activitylogs'  => ['en' => 'Activity Logs',       'ar' => 'سجل التغييرات'],

    // Phase 1 - New resources
    'offices'       => ['en' => 'Offices',           'ar' => 'المكاتب العقارية'],
    'subscriptions' => ['en' => 'Subscriptions',     'ar' => 'الاشتراكات'],
    'payments'      => ['en' => 'Payments',          'ar' => 'المدفوعات'],
    'plans'         => ['en' => 'Plans',             'ar' => 'الباقات'],
    'properties'    => ['en' => 'Properties',        'ar' => 'العقارات'],
    'property-types'=> ['en' => 'Property Types',    'ar' => 'أنواع العقارات'],
    'offer-types'   => ['en' => 'Offer Types',       'ar' => 'أنواع العروض'],
    'reports'       => ['en' => 'Reports',           'ar' => 'التقارير'],

    // Phase 2 - New resources
    'currencies'     => ['en' => 'Currencies',        'ar' => 'العملات'],
    'advertisements' => ['en' => 'Advertisements',    'ar' => 'الإعلانات'],
    'promotions'     => ['en' => 'Promotions',        'ar' => 'العروض الخاصة'],

    // Phase 3 - Reviews, Complaints, Conversations
    'reviews'        => ['en' => 'Reviews',           'ar' => 'التقييمات'],
    'complaints'     => ['en' => 'Complaints',        'ar' => 'الشكاوى والمقترحات'],
    'conversations'  => ['en' => 'Conversations',     'ar' => 'المحادثات'],

    ],

    /*
    |--------------------------------------------------------------------------
    | Action Labels (واجهة المستخدم)
    |--------------------------------------------------------------------------
    | ترجمة أسماء الأفعال للعرض فقط (لا تُخزن في DB).
    */
    'action_labels' => [
        'view'   => ['en' => 'View',   'ar' => 'عرض'],
        'create' => ['en' => 'Create', 'ar' => 'إنشاء'],
        'edit'   => ['en' => 'Edit',   'ar' => 'تعديل'],
        'update' => ['en' => 'Update', 'ar' => 'تعديل'],
        'delete' => ['en' => 'Delete', 'ar' => 'حذف'],
        'activate' => ['en' => 'Activate', 'ar' => 'تفعيل'],
        'verify' => ['en' => 'Verify', 'ar' => 'توثيق'],
        'renew'  => ['en' => 'Renew',  'ar' => 'تجديد'],
        'cancel' => ['en' => 'Cancel', 'ar' => 'إلغاء'],
        'confirm'=> ['en' => 'Confirm','ar' => 'تأكيد'],
        'reject' => ['en' => 'Reject', 'ar' => 'رفض'],
    ],

];
