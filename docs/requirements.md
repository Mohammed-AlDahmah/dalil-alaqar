# وثيقة المتطلبات

## المقدمة

تحدد هذه الوثيقة متطلبات المرحلة الأولى من نظام إدارة العقارات متعدد المكاتب. يمكّن النظام المسؤولين الرئيسيين والمسؤولين من إدارة مكاتب العقارات وخطط الاشتراك والمدفوعات والبيانات الأساسية للنظام من خلال لوحة تحكم إدارية شاملة. تؤسس المرحلة الأولى البنية التحتية الأساسية بما في ذلك المصادقة والصلاحيات والمواقع الجغرافية وتصنيفات العقارات وإدارة الاشتراكات مع معالجة المدفوعات اليدوية.

تم بناء النظام باستخدام Laravel 11 في الخلفية مع Vue.js 3 + Inertia.js + Tailwind CSS في الواجهة الأمامية، مع استخدام Rinvex Laravel Subscriptions لإدارة الاشتراكات المرنة، وحزم Spatie للصلاحيات وتسجيل الأنشطة، وMySQL 8.0+ لتخزين البيانات.

## المصطلحات

- **System**: تطبيق نظام إدارة العقارات
- **Admin_Dashboard**: واجهة الإدارة المستندة إلى الويب لإدارة النظام
- **Super_Admin**: مستخدم لديه صلاحية وصول كاملة للنظام والتحكم في جميع الميزات
- **Admin**: مستخدم لديه صلاحيات لإدارة المكاتب والاشتراكات وعرض التقارير
- **Office_Owner**: مستخدم يمتلك مكتب عقارات (ميزة المرحلة الثانية)
- **Office**: كيان تجاري عقاري مع إمكانيات الاشتراك وإدارة العقارات
- **Subscription**: خطة خدمة محددة بوقت مرتبطة بمكتب
- **Plan**: قالب اشتراك يحدد الميزات والحدود والأسعار
- **Payment**: سجل معاملة مالية لفوترة الاشتراك
- **Property_Type**: فئة تصنيف للعقارات (شقة، فيلا، أرض، إلخ)
- **Offer_Type**: تصنيف لقوائم العقارات (للبيع، للإيجار)
- **Governorate**: قسم إداري جغرافي من المستوى الأعلى
- **City**: قسم جغرافي من المستوى الثاني ضمن محافظة
- **District**: قسم جغرافي من المستوى الثالث ضمن مدينة
- **Billing_Period**: مدة دورة الاشتراك (تجريبي، شهري، ربع سنوي، نصف سنوي، سنوي)
- **Authentication_System**: آلية مصادقة المستخدم المستندة إلى Laravel Sanctum
- **Permission_System**: آلية التحكم في الوصول المستندة إلى Spatie Laravel Permission
- **Activity_Log**: سجل زمني لإجراءات النظام يتم تتبعه بواسطة Spatie Activity Log
- **Media_Library**: نظام Spatie Media Library لإدارة الملفات
- **API**: نقاط نهاية واجهة برمجة التطبيقات لعمليات النظام
- **Rinvex_Subscriptions**: حزمة Laravel من طرف ثالث لإدارة منطق الاشتراكات

## المتطلبات

### المتطلب 1: مصادقة المستخدم وإدارة الجلسات

**قصة المستخدم:** بصفتي مسؤول رئيسي أو مسؤول، أريد تسجيل الدخول بشكل آمن إلى النظام، حتى أتمكن من الوصول إلى لوحة التحكم الإدارية وتنفيذ العمليات المصرح بها.

#### معايير القبول

1. WHEN يقدم المستخدم بيانات اعتماد صالحة، THE Authentication_System SHALL إنشاء جلسة مصادقة وإعادة التوجيه إلى Admin_Dashboard
2. WHEN يقدم المستخدم بيانات اعتماد غير صالحة، THE Authentication_System SHALL إرجاع رسالة خطأ ورفض الوصول
3. WHEN يطلب مستخدم مصادق عليه تسجيل الخروج، THE Authentication_System SHALL إنهاء الجلسة وإعادة التوجيه إلى صفحة تسجيل الدخول
4. WHEN يحاول مستخدم غير مصادق عليه الوصول إلى مسارات محمية، THE Authentication_System SHALL إعادة التوجيه إلى صفحة تسجيل الدخول
5. THE Authentication_System SHALL تسجيل الطابع الزمني لآخر تسجيل دخول لكل مصادقة ناجحة
6. WHEN تنتهي صلاحية جلسة المستخدم بعد 120 دقيقة من عدم النشاط، THE Authentication_System SHALL طلب إعادة المصادقة

### المتطلب 2: التحكم في الوصول المبني على الأدوار

**قصة المستخدم:** بصفتي مسؤول رئيسي، أريد تحديد الأدوار والصلاحيات، حتى أتمكن من التحكم في ما يمكن للمستخدمين المختلفين الوصول إليه وتعديله في النظام.

#### معايير القبول

1. THE Permission_System SHALL دعم أربعة أدوار محددة مسبقًا: Super_Admin و Admin و Office_Owner و Office_Employee
2. WHEN ينشئ Super_Admin دورًا، THE Permission_System SHALL السماح بتعيين صلاحيات متعددة لهذا الدور
3. WHEN يتم تعيين دور لمستخدم، THE Permission_System SHALL منح جميع الصلاحيات المرتبطة بهذا الدور
4. WHEN يحاول مستخدم الوصول إلى مورد محمي، THE Permission_System SHALL التحقق من أن المستخدم لديه الصلاحية المطلوبة
5. WHEN يفتقر المستخدم إلى الصلاحيات المطلوبة، THE Permission_System SHALL رفض الوصول وإرجاع استجابة 403 Forbidden
6. THE Permission_System SHALL السماح لـ Super_Admin بإنشاء وقراءة وتحديث وحذف الأدوار والصلاحيات
7. THE Permission_System SHALL منع حذف الأدوار المعينة حاليًا للمستخدمين

### المتطلب 3: إدارة المستخدمين

**قصة المستخدم:** بصفتي مسؤول رئيسي، أريد إدارة مستخدمي النظام، حتى أتمكن من التحكم في من لديه حق الوصول إلى لوحة التحكم الإدارية وأدوارهم.

#### معايير القبول

1. WHEN ينشئ Super_Admin مستخدمًا، THE System SHALL طلب حقول name و email و password و phone و user_type
2. THE System SHALL التحقق من أن عناوين البريد الإلكتروني فريدة عبر جميع المستخدمين
3. WHEN يتم إنشاء مستخدم بـ user_type "admin"، THE System SHALL عدم طلب office_id
4. WHEN يتم إنشاء مستخدم بـ user_type "office_owner"، THE System SHALL طلب office_id صالح
5. THE System SHALL تشفير جميع كلمات المرور باستخدام bcrypt قبل التخزين
6. WHEN يحدث Super_Admin مستخدمًا، THE System SHALL السماح بتعديل name و email و phone و role و status
7. WHEN يلغي Super_Admin تفعيل مستخدم، THE System SHALL تعيين status إلى "inactive" ومنع هذا المستخدم من تسجيل الدخول
8. THE System SHALL دعم الحذف الناعم للمستخدمين، مع الحفاظ على السجلات لأغراض التدقيق
9. THE System SHALL السماح لـ Super_Admin برفع وربط صورة رمزية بكل ملف تعريف مستخدم

### المتطلب 4: إدارة التسلسل الهرمي للمواقع الجغرافية

**قصة المستخدم:** بصفتي مسؤول، أريد إدارة المحافظات والمدن والأحياء، حتى يمكن تحديد موقع المكاتب والعقارات بدقة ضمن التسلسل الهرمي الجغرافي.

#### معايير القبول

1. WHEN ينشئ Admin محافظة (Governorate)، THE System SHALL طلب حقول name و code و status
2. WHEN ينشئ Admin مدينة (City)، THE System SHALL طلب حقول name و code و governorate_id و status
3. WHEN ينشئ Admin حيًا (District)، THE System SHALL طلب حقول name و code و city_id و status
4. THE System SHALL التحقق من أن رموز المحافظات فريدة عبر جميع المحافظات
5. THE System SHALL التحقق من أن رموز المدن فريدة ضمن كل محافظة
6. THE System SHALL التحقق من أن رموز الأحياء فريدة ضمن كل مدينة
7. WHEN يلغي Admin تفعيل محافظة، THE System SHALL نشر حالة عدم التفعيل إلى جميع المدن والأحياء المرتبطة
8. THE System SHALL توفير نقطة نهاية API تُرجع المدن مصفاة حسب governorate_id
9. THE System SHALL توفير نقطة نهاية API تُرجع الأحياء مصفاة حسب city_id
10. THE System SHALL دعم الحذف الناعم للكيانات الجغرافية، مع الحفاظ على السجلات لسلامة البيانات التاريخية

### المتطلب 5: إدارة أنواع العقارات وأنواع العروض

**قصة المستخدم:** بصفتي مسؤول، أريد إدارة أنواع العقارات وأنواع العروض، حتى تتمكن المكاتب من تصنيف قوائم عقاراتها بشكل متسق.

#### معايير القبول

1. WHEN ينشئ Admin نوع عقار (Property_Type)، THE System SHALL طلب حقول name و icon و status
2. THE System SHALL السماح بحقول description و order اختيارية لـ Property_Type
3. WHEN ينشئ Admin نوع عرض (Offer_Type)، THE System SHALL طلب حقول name و status
4. THE System SHALL التحقق من أن أسماء Property_Type فريدة عبر جميع أنواع العقارات
5. THE System SHALL التحقق من أن أسماء Offer_Type فريدة عبر جميع أنواع العروض
6. WHEN تحتوي سجلات Property_Type على قيم order، THE System SHALL ترتيبها حسب order بتسلسل تصاعدي عند استرجاعها
7. THE System SHALL دعم الحذف الناعم لسجلات Property_Type و Offer_Type
8. THE System SHALL منع حذف سجلات Property_Type أو Offer_Type المشار إليها من قبل عقارات موجودة

### المتطلب 6: إدارة خطط الاشتراك

**قصة المستخدم:** بصفتي مسؤول رئيسي، أريد إنشاء وإدارة خطط الاشتراك، حتى تتمكن المكاتب من الاشتراك في مستويات خدمة مختلفة بميزات وحدود متنوعة.

#### معايير القبول

1. WHEN ينشئ Super_Admin خطة (Plan)، THE System SHALL طلب حقول name و description و status
2. THE System SHALL السماح لـ Super_Admin بتحديد مستويات تسعير متعددة لكل Plan بناءً على Billing_Period
3. WHEN يضيف Super_Admin مستوى تسعير، THE System SHALL طلب حقول billing_period و price
4. THE System SHALL دعم خمس فترات فوترة: trial و monthly و quarterly و semi_annual و annual
5. WHEN يحدد Super_Admin ميزات الخطة، THE System SHALL السماح بتحديد اسم الميزة والقيمة وترتيب الفرز
6. THE System SHALL السماح لـ Super_Admin بتعيين حد max_properties كميزة للخطة
7. THE System SHALL التحقق من أن أسماء الخطط فريدة عبر جميع الخطط
8. WHEN يلغي Super_Admin تفعيل خطة، THE System SHALL منع الاشتراكات الجديدة في تلك الخطة مع الحفاظ على الاشتراكات الموجودة
9. THE System SHALL التكامل مع Rinvex_Subscriptions لتخزين وإدارة الخطط

### المتطلب 7: إدارة المكاتب

**قصة المستخدم:** بصفتي مسؤول، أريد إدارة مكاتب العقارات، حتى أتمكن من التحكم في الشركات التي يمكنها استخدام النظام ومراقبة معلوماتها.

#### معايير القبول

1. WHEN ينشئ Admin مكتبًا (Office)، THE System SHALL طلب حقول name و email و phone و governorate_id
2. THE System SHALL السماح بحقول اختيارية: slug و logo و whatsapp_number و commercial_license و description و website و facebook و instagram و twitter و city و district و address و latitude و longitude
3. THE System SHALL إنشاء slug فريد من اسم المكتب إذا لم يتم توفير slug
4. THE System SHALL التحقق من أن عناوين البريد الإلكتروني للمكاتب فريدة عبر جميع المكاتب
5. THE System SHALL التحقق من أن slugs المكاتب فريدة عبر جميع المكاتب
6. WHEN يرفع Admin شعار مكتب، THE System SHALL استخدام Media_Library لتخزين وربط الصورة
7. THE System SHALL تعيين latitude و longitude كحقول قابلة للقيمة الفارغة، مما يسمح بمكاتب بدون إحداثيات دقيقة
8. WHEN يحدث Admin مكتبًا، THE System SHALL السماح بتعديل جميع حقول المكتب باستثناء id والطوابع الزمنية
9. WHEN يلغي Admin تفعيل مكتب، THE System SHALL تعيين status إلى "inactive" ومنع مستخدمي المكتب من الوصول إلى ميزات المكتب
10. THE System SHALL دعم الحذف الناعم للمكاتب، مع الحفاظ على السجلات لأغراض التدقيق والتاريخية
11. THE System SHALL تهيئة rating إلى 0 و total_ratings إلى 0 و total_properties إلى 0 و total_views إلى 0 عند إنشاء مكتب
12. THE System SHALL تعيين is_verified إلى false افتراضيًا عند إنشاء مكتب

### المتطلب 8: إدارة اشتراكات المكاتب

**قصة المستخدم:** بصفتي مسؤول، أريد تعيين وإدارة اشتراكات المكاتب، حتى أتمكن من التحكم في مدة وصولهم وحدود الميزات.

#### معايير القبول

1. WHEN ينشئ Admin اشتراكًا لمكتب، THE System SHALL طلب حقول office_id و plan_id و billing_period
2. THE System SHALL حساب subscription_start_date كالتاريخ الحالي عند إنشاء اشتراك جديد
3. WHEN يتم إنشاء اشتراك بـ billing_period "monthly"، THE System SHALL تعيين subscription_end_date إلى 30 يومًا من تاريخ البدء
4. WHEN يتم إنشاء اشتراك بـ billing_period "quarterly"، THE System SHALL تعيين subscription_end_date إلى 90 يومًا من تاريخ البدء
5. WHEN يتم إنشاء اشتراك بـ billing_period "semi_annual"، THE System SHALL تعيين subscription_end_date إلى 180 يومًا من تاريخ البدء
6. WHEN يتم إنشاء اشتراك بـ billing_period "annual"، THE System SHALL تعيين subscription_end_date إلى 365 يومًا من تاريخ البدء
7. WHEN يتم إنشاء اشتراك بـ billing_period "trial"، THE System SHALL تعيين subscription_end_date إلى 14 يومًا من تاريخ البدء
8. THE System SHALL نسخ حد max_properties من Plan إلى Office عند إنشاء الاشتراك
9. WHEN يجدد Admin اشتراكًا، THE System SHALL تمديد subscription_end_date بناءً على billing_period المحدد
10. WHEN يلغي Admin اشتراكًا، THE System SHALL تعيين subscription_end_date إلى التاريخ الحالي
11. THE System SHALL التكامل مع Rinvex_Subscriptions لإدارة دورة حياة الاشتراك
12. THE System SHALL تحديث حقل subscription_type للمكتب ليطابق اسم Plan المعين

### المتطلب 9: معالجة وتتبع المدفوعات

**قصة المستخدم:** بصفتي مسؤول، أريد تسجيل وإدارة مدفوعات الاشتراك، حتى أتمكن من تتبع الإيرادات والتحقق من اكتمال الدفع قبل تفعيل الاشتراكات.

#### معايير القبول

1. WHEN يتم إنشاء دفعة (Payment)، THE System SHALL طلب حقول office_id و subscription_id و plan_id و billing_period و amount و payment_method
2. THE System SHALL دعم طريقتي دفع: "cash" و "bank_transfer"
3. WHEN يتم إنشاء دفعة، THE System SHALL تعيين payment_status إلى "pending" افتراضيًا
4. WHEN تكون payment_method "bank_transfer"، THE System SHALL السماح برفع صورة payment_proof باستخدام Media_Library
5. WHEN يؤكد Admin دفعة، THE System SHALL تعيين payment_status إلى "confirmed" وتسجيل confirmed_by user_id وتعيين الطابع الزمني confirmed_at
6. WHEN يرفض Admin دفعة، THE System SHALL تعيين payment_status إلى "rejected" وطلب نص rejection_reason
7. THE System SHALL منع تعديل المدفوعات المؤكدة أو المرفوضة
8. THE System SHALL حساب حقل amount بناءً على تسعير Plan للـ billing_period المحدد
9. WHEN يتم تأكيد دفعة، THE System SHALL تفعيل أو تمديد اشتراك المكتب المرتبط
10. THE System SHALL توفير عرض قائمة لجميع المدفوعات المعلقة لمراجعة Admin

### المتطلب 10: إحصائيات ومراقبة لوحة التحكم الإدارية

**قصة المستخدم:** بصفتي مسؤول، أريد عرض إحصائيات النظام والأنشطة الأخيرة على لوحة التحكم، حتى أتمكن من مراقبة صحة النظام وأنماط الاستخدام.

#### معايير القبول

1. THE Admin_Dashboard SHALL عرض العدد الإجمالي للمكاتب النشطة
2. THE Admin_Dashboard SHALL عرض العدد الإجمالي للمدفوعات المعلقة
3. THE Admin_Dashboard SHALL عرض العدد الإجمالي للاشتراكات التي تنتهي خلال 7 أيام
4. THE Admin_Dashboard SHALL عرض إجمالي الإيرادات من المدفوعات المؤكدة في الشهر الحالي
5. THE Admin_Dashboard SHALL عرض رسم بياني يوضح توزيع الاشتراكات حسب billing_period
6. THE Admin_Dashboard SHALL عرض رسم بياني يوضح اتجاهات الإيرادات خلال الأشهر الستة الماضية
7. THE Admin_Dashboard SHALL عرض أحدث 10 إدخالات من Activity_Log
8. THE Admin_Dashboard SHALL عرض قائمة بـ 5 مكاتب لديها اشتراكات تنتهي خلال 3 أيام
9. WHEN ينقر Admin على إحصائية في لوحة التحكم، THE System SHALL الانتقال إلى صفحة الإدارة ذات الصلة مع تطبيق الفلاتر المناسبة

### المتطلب 11: تسجيل الأنشطة ومسار التدقيق

**قصة المستخدم:** بصفتي مسؤول رئيسي، أريد تتبع جميع إجراءات النظام المهمة، حتى أتمكن من تدقيق التغييرات والتحقيق في المشكلات.

#### معايير القبول

1. WHEN ينشئ مستخدم أو يحدث أو يحذف مكتبًا (Office)، THE System SHALL تسجيل الإجراء باستخدام Activity_Log
2. WHEN ينشئ مستخدم أو يحدث أو يحذف اشتراكًا (Subscription)، THE System SHALL تسجيل الإجراء باستخدام Activity_Log
3. WHEN يؤكد مستخدم أو يرفض دفعة (Payment)، THE System SHALL تسجيل الإجراء باستخدام Activity_Log
4. WHEN ينشئ مستخدم أو يحدث أو يحذف مستخدمًا (User)، THE System SHALL تسجيل الإجراء باستخدام Activity_Log
5. WHEN ينشئ مستخدم أو يحدث أو يحذف دورًا أو صلاحية (Role أو Permission)، THE System SHALL تسجيل الإجراء باستخدام Activity_Log
6. THE Activity_Log SHALL تسجيل المستخدم الذي نفذ الإجراء ونوع الإجراء والنموذج المتأثر والطابع الزمني
7. THE Activity_Log SHALL تخزين القيم السابقة والجديدة لعمليات التحديث
8. THE System SHALL توفير عارض Activity_Log في Admin_Dashboard مع التصفية حسب المستخدم ونوع النموذج ونطاق التاريخ
9. THE System SHALL الاحتفاظ بسجلات Activity_Log لمدة لا تقل عن 365 يومًا

### المتطلب 12: إدارة التحقق من المكاتب

**قصة المستخدم:** بصفتي مسؤول، أريد التحقق من المكاتب بعد مراجعة وثائقها، حتى يمكن تمييز المكاتب المحققة من غير المحققة.

#### معايير القبول

1. WHEN يحقق Admin مكتبًا، THE System SHALL تعيين is_verified إلى true وتسجيل verification_date كالطابع الزمني الحالي
2. WHEN يلغي Admin التحقق من مكتب، THE System SHALL تعيين is_verified إلى false ومسح verification_date
3. THE System SHALL عرض حالة التحقق في عرض قائمة المكاتب
4. THE System SHALL السماح بتصفية المكاتب حسب حالة التحقق في Admin_Dashboard
5. THE System SHALL طلب دور Super_Admin أو Admin لتنفيذ إجراءات التحقق

### المتطلب 13: إدارة إعدادات النظام

**قصة المستخدم:** بصفتي مسؤول رئيسي، أريد تكوين إعدادات النظام على مستوى النظام، حتى أتمكن من تخصيص سلوك النظام ومظهره.

#### معايير القبول

1. THE System SHALL توفير واجهة إعدادات للتكوين العام بما في ذلك اسم النظام والشعار ومعلومات الاتصال
2. THE System SHALL توفير تكوين إعدادات البريد الإلكتروني بما في ذلك خادم SMTP والمنفذ واسم المستخدم وكلمة المرور
3. THE System SHALL توفير تكوين إعدادات الدفع بما في ذلك طرق الدفع المدعومة وبيانات اعتماد البوابة
4. WHEN يحدث Super_Admin الإعدادات، THE System SHALL التحقق من الحقول المطلوبة قبل الحفظ
5. THE System SHALL تخزين الإعدادات في جدول أو ملف تكوين مخصص
6. THE System SHALL تطبيق الإعدادات المحدثة فورًا دون الحاجة إلى إعادة تشغيل التطبيق

### المتطلب 14: إنشاء التقارير

**قصة المستخدم:** بصفتي مسؤول، أريد إنشاء تقارير عن الإيرادات ونشاط المكاتب والاشتراكات، حتى أتمكن من تحليل أداء النظام واتخاذ قرارات مستنيرة.

#### معايير القبول

1. THE System SHALL توفير تقرير إيرادات يوضح إجمالي المدفوعات المؤكدة مجمعة حسب الشهر
2. THE System SHALL توفير تقرير إيرادات قابل للتصفية حسب نطاق التاريخ و payment_method
3. THE System SHALL توفير تقرير نشاط المكاتب يوضح توزيع حالة الاشتراك
4. THE System SHALL توفير تقرير اشتراكات يوضح الاشتراكات النشطة والمنتهية والتي على وشك الانتهاء
5. THE System SHALL السماح بتصدير التقارير إلى تنسيق CSV
6. WHEN ينشئ Admin تقريرًا، THE System SHALL إكمال العملية خلال 10 ثوانٍ لمجموعات البيانات حتى 10,000 سجل

### المتطلب 15: نقاط نهاية API لتكامل النظام

**قصة المستخدم:** بصفتي مطور، أريد نقاط نهاية RESTful API لجميع العمليات الأساسية، حتى أتمكن من التكامل مع النظام برمجيًا ودعم تطبيقات الهاتف المحمول المستقبلية.

#### معايير القبول

1. THE API SHALL توفير نقاط نهاية المصادقة: POST /api/login و POST /api/logout و GET /api/user
2. THE API SHALL توفير نقاط نهاية المكاتب: GET /api/offices و POST /api/offices و GET /api/offices/{id} و PUT /api/offices/{id} و DELETE /api/offices/{id}
3. THE API SHALL توفير نقاط نهاية الاشتراكات: GET /api/subscriptions و POST /api/subscriptions و GET /api/subscriptions/{id} و PUT /api/subscriptions/{id} و DELETE /api/subscriptions/{id}
4. THE API SHALL توفير نقاط نهاية الخطط: GET /api/plans و POST /api/plans و GET /api/plans/{id} و PUT /api/plans/{id} و DELETE /api/plans/{id}
5. THE API SHALL توفير نقاط نهاية المدفوعات: GET /api/payments و POST /api/payments و PUT /api/payments/{id}/confirm و PUT /api/payments/{id}/reject
6. THE API SHALL توفير نقاط نهاية أنواع العقارات: GET /api/property-types و POST /api/property-types و GET /api/property-types/{id} و PUT /api/property-types/{id} و DELETE /api/property-types/{id}
7. THE API SHALL توفير نقاط نهاية المواقع: GET /api/governorates و GET /api/cities و GET /api/districts و GET /api/governorates/{id}/cities و GET /api/cities/{id}/districts
8. THE API SHALL إرجاع استجابات JSON بهيكل متسق يتضمن حقول data و message و status
9. WHEN يفشل طلب API في التحقق، THE API SHALL إرجاع رمز حالة 422 مع رسائل خطأ مفصلة
10. THE API SHALL طلب المصادقة باستخدام رموز Laravel Sanctum لجميع نقاط النهاية باستثناء تسجيل الدخول
11. THE API SHALL فرض فحوصات الصلاحيات لجميع نقاط النهاية المحمية
12. WHEN يكون طلب API غير مصرح به، THE API SHALL إرجاع رمز حالة 401
13. WHEN يكون طلب API محظورًا، THE API SHALL إرجاع رمز حالة 403

### المتطلب 16: التحقق من صحة البيانات وسلامتها

**قصة المستخدم:** بصفتي مطور، أريد التحقق الشامل من صحة البيانات، حتى يحافظ النظام على سلامة البيانات ويمنع الإدخالات غير الصالحة.

#### معايير القبول

1. THE System SHALL التحقق من أن حقول البريد الإلكتروني تتوافق مع تنسيق البريد الإلكتروني RFC 5322
2. THE System SHALL التحقق من أن حقول الهاتف تحتوي فقط على أرقام ومسافات والأحرف +, -, (, )
3. THE System SHALL التحقق من أن حقول URL تتوافق مع تنسيق URL صالح لـ website و facebook و instagram و twitter
4. THE System SHALL التحقق من أن قيم latitude بين -90 و 90 درجة
5. THE System SHALL التحقق من أن قيم longitude بين -180 و 180 درجة
6. THE System SHALL التحقق من أن حقول التاريخ بتنسيق تاريخ صالح وليست في المستقبل عند تمثيل أحداث ماضية
7. THE System SHALL التحقق من وجود مراجع المفاتيح الخارجية قبل إنشاء أو تحديث السجلات
8. THE System SHALL التحقق من أن الحقول الرقمية تحتوي على أرقام صالحة ضمن نطاقات مقبولة
9. WHEN يفشل التحقق، THE System SHALL إرجاع جميع أخطاء التحقق في استجابة واحدة
10. THE System SHALL تعقيم جميع مدخلات النص لمنع هجمات XSS

### المتطلب 17: واجهة لوحة التحكم الإدارية المتجاوبة

**قصة المستخدم:** بصفتي مسؤول، أريد واجهة لوحة تحكم متجاوبة، حتى أتمكن من إدارة النظام من أجهزة الكمبيوتر المكتبية والأجهزة اللوحية والأجهزة المحمولة.

#### معايير القبول

1. THE Admin_Dashboard SHALL العرض بشكل صحيح على عروض الشاشة من 320px إلى 2560px
2. THE Admin_Dashboard SHALL استخدام أدوات Tailwind CSS المتجاوبة لتكيف التخطيط
3. WHEN يتم العرض على شاشات أصغر من 768px، THE Admin_Dashboard SHALL عرض قائمة شريط جانبي قابلة للطي
4. WHEN يتم العرض على شاشات 768px أو أكبر، THE Admin_Dashboard SHALL عرض قائمة شريط جانبي دائمة
5. THE Admin_Dashboard SHALL عرض جداول البيانات مع التمرير الأفقي على الشاشات الصغيرة
6. THE Admin_Dashboard SHALL استخدام طباعة متجاوبة تتناسب بشكل مناسب عبر أحجام الأجهزة
7. THE Admin_Dashboard SHALL الحفاظ على سهولة الاستخدام والقراءة على الأجهزة التي تدعم اللمس

### المتطلب 18: إمكانيات البحث والتصفية

**قصة المستخدم:** بصفتي مسؤول، أريد البحث وتصفية السجلات في عروض القوائم، حتى أتمكن من العثور بسرعة على مكاتب أو مستخدمين أو اشتراكات أو مدفوعات محددة.

#### معايير القبول

1. THE System SHALL توفير حقل بحث للمكاتب يصفي حسب name أو email أو phone أو commercial_license
2. THE System SHALL توفير فلاتر للمكاتب حسب status و governorate وحالة التحقق وحالة الاشتراك
3. THE System SHALL توفير حقل بحث للمستخدمين يصفي حسب name أو email أو phone
4. THE System SHALL توفير فلاتر للمستخدمين حسب user_type و status و role
5. THE System SHALL توفير فلاتر للاشتراكات حسب status و plan و billing_period
6. THE System SHALL توفير فلاتر للمدفوعات حسب payment_status و payment_method ونطاق التاريخ
7. WHEN يطبق مستخدم بحثًا أو فلاتر، THE System SHALL تحديث النتائج خلال ثانيتين
8. THE System SHALL الحفاظ على معاملات البحث والفلاتر في URL للإشارات المرجعية والمشاركة

### المتطلب 19: ترقيم الصفحات لمجموعات البيانات الكبيرة

**قصة المستخدم:** بصفتي مسؤول، أريد عروض قوائم مرقمة، حتى أتمكن من تصفح مجموعات البيانات الكبيرة بكفاءة دون تدهور الأداء.

#### معايير القبول

1. THE System SHALL ترقيم جميع عروض القوائم بحجم صفحة افتراضي 20 سجلًا
2. THE System SHALL السماح للمستخدمين باختيار أحجام صفحات 10 أو 20 أو 50 أو 100 سجل
3. THE System SHALL عرض عناصر تحكم الترقيم التي تظهر الصفحة الحالية وإجمالي الصفحات وأزرار التنقل
4. THE System SHALL عرض العدد الإجمالي للسجلات المطابقة للفلاتر الحالية
5. WHEN ينتقل مستخدم إلى صفحة مختلفة، THE System SHALL تحميل وعرض النتائج خلال ثانيتين
6. THE System SHALL الحفاظ على حالة الترقيم عند الانتقال للخلف من عروض التفاصيل

### المتطلب 20: معالجة الأخطاء وملاحظات المستخدم

**قصة المستخدم:** بصفتي مستخدم، أريد رسائل خطأ وملاحظات واضحة، حتى أفهم ما حدث من خطأ وكيفية تصحيح المشكلات.

#### معايير القبول

1. WHEN يفشل إرسال نموذج في التحقق، THE System SHALL عرض رسائل الخطأ بجوار حقول النموذج ذات الصلة
2. WHEN يحدث خطأ في الخادم، THE System SHALL عرض رسالة خطأ سهلة الاستخدام دون الكشف عن التفاصيل التقنية
3. WHEN تنجح عملية، THE System SHALL عرض إشعار نجاح لمدة 3 ثوانٍ
4. WHEN يتم طلب عملية حذف، THE System SHALL عرض مربع حوار تأكيد قبل المتابعة
5. THE System SHALL تسجيل معلومات الخطأ التفصيلية في سجلات الخادم لتصحيح الأخطاء مع عرض رسائل مبسطة للمستخدمين
6. WHEN يفشل طلب شبكة، THE System SHALL عرض خيار إعادة المحاولة للمستخدم
7. THE System SHALL عرض مؤشرات التحميل أثناء العمليات غير المتزامنة التي تستغرق أكثر من 500 ميلي ثانية

### المتطلب 21: دعم اللغة العربية

**قصة المستخدم:** بصفتي مستخدم يتحدث العربية، أريد الواجهة بأكملها باللغة العربية، حتى أتمكن من استخدام النظام بلغتي الأم.

#### معايير القبول

1. THE System SHALL عرض جميع نصوص الواجهة والتسميات والرسائل باللغة العربية
2. THE System SHALL استخدام اتجاه النص من اليمين إلى اليسار (RTL) في جميع أنحاء الواجهة
3. THE System SHALL تخزين جميع المحتوى الذي ينشئه المستخدم باللغة العربية دون الحاجة إلى ترجمات إنجليزية
4. THE System SHALL تنسيق التواريخ والأرقام وفقًا لاتفاقيات اللغة العربية المحلية
5. THE System SHALL استخدام خطوط عربية تضمن القراءة عبر جميع عناصر الواجهة
6. THE System SHALL التحقق من أن جميع حقول النص في قاعدة البيانات تدعم ترميز UTF-8 للأحرف العربية

### المتطلب 22: مخطط قاعدة البيانات والترحيلات

**قصة المستخدم:** بصفتي مطور، أريد ترحيلات قاعدة بيانات منظمة بشكل جيد، حتى يمكن التحكم في إصدار مخطط قاعدة البيانات ونشره بشكل متسق.

#### معايير القبول

1. THE System SHALL توفير ترحيلات Laravel لجميع جداول قاعدة البيانات
2. THE System SHALL تحديد فهارس مناسبة على المفاتيح الخارجية والأعمدة المستعلم عنها بشكل متكرر
3. THE System SHALL استخدام الحذف الناعم (الطابع الزمني deleted_at) للمكاتب والمستخدمين والاشتراكات والكيانات الجغرافية
4. THE System SHALL تحديد الطوابع الزمنية created_at و updated_at لجميع الجداول
5. THE System SHALL استخدام أنواع بيانات مناسبة: VARCHAR للنص و INT للأعداد الصحيحة و DECIMAL للعملة و TIMESTAMP للتواريخ
6. THE System SHALL تحديد قيود المفاتيح الخارجية مع قواعد cascade المناسبة
7. THE System SHALL توفير seeders للبيانات الأولية بما في ذلك الأدوار والصلاحيات ونماذج المواقع الجغرافية

### المتطلب 23: رفع الملفات وإدارة الوسائط

**قصة المستخدم:** بصفتي مسؤول، أريد رفع وإدارة الصور للمكاتب والمستخدمين، حتى يتمكن النظام من عرض الشعارات والصور الرمزية.

#### معايير القبول

1. THE System SHALL استخدام Media_Library للتعامل مع جميع عمليات رفع الملفات
2. THE System SHALL التحقق من أن الصور المرفوعة بتنسيق JPEG أو PNG أو WebP
3. THE System SHALL التحقق من أن الصور المرفوعة لا تتجاوز 5MB في حجم الملف
4. WHEN يتم رفع صورة، THE System SHALL إنشاء نسخة مصغرة بحجم 150x150 بكسل
5. WHEN يتم رفع صورة لشعار مكتب، THE System SHALL تغيير حجمها إلى حد أقصى 500x500 بكسل مع الحفاظ على نسبة العرض إلى الارتفاع
6. THE System SHALL تخزين الملفات المرفوعة في دليل آمن لا يمكن الوصول إليه مباشرة عبر عناوين URL للويب
7. THE System SHALL تقديم الصور المرفوعة من خلال مسارات مصادق عليها مع فحوصات الصلاحيات
8. WHEN يتم حذف مكتب أو مستخدم، THE System SHALL حذف ملفات الوسائط المرتبطة

### المتطلب 24: متطلبات الأداء وقابلية التوسع

**قصة المستخدم:** بصفتي مسؤول نظام، أريد أن يعمل النظام بكفاءة تحت الحمل، حتى يختبر المستخدمون أوقات استجابة سريعة حتى مع نمو البيانات.

#### معايير القبول

1. THE System SHALL الاستجابة لطلبات الصفحة خلال ثانية واحدة لمجموعات البيانات حتى 1,000 سجل
2. THE System SHALL الاستجابة لطلبات API خلال 500 ميلي ثانية لعمليات السجل الواحد
3. THE System SHALL استخدام تحسين استعلامات قاعدة البيانات بما في ذلك التحميل المسبق لمنع مشاكل استعلام N+1
4. THE System SHALL تنفيذ التخزين المؤقت للبيانات التي يتم الوصول إليها بشكل متكرر مثل المواقع الجغرافية وأنواع العقارات
5. THE System SHALL استخدام فهارس قاعدة البيانات على الأعمدة المستخدمة في جمل WHERE و JOIN و ORDER BY
6. THE System SHALL التعامل مع الطلبات المتزامنة من ما يصل إلى 50 مستخدمًا في وقت واحد دون تدهور الأداء

### المتطلب 25: متطلبات الأمان

**قصة المستخدم:** بصفتي مسؤول واعٍ بالأمان، أريد أن يحمي النظام من الثغرات الشائعة، حتى يتم الحفاظ على بيانات المستخدم وسلامة النظام.

#### معايير القبول

1. THE System SHALL الحماية من حقن SQL باستخدام استعلامات معلمية لجميع عمليات قاعدة البيانات
2. THE System SHALL الحماية من هجمات XSS عن طريق تجاوز جميع المحتوى الذي ينشئه المستخدم قبل العرض
3. THE System SHALL الحماية من هجمات CSRF عن طريق التحقق من رموز CSRF على جميع الطلبات التي تغير الحالة
4. THE System SHALL فرض HTTPS لجميع الاتصالات في بيئات الإنتاج
5. THE System SHALL تنفيذ تحديد المعدل على نقاط نهاية المصادقة لمنع هجمات القوة الغاشمة
6. THE System SHALL تشفير جميع كلمات المرور باستخدام bcrypt بعامل تكلفة لا يقل عن 10
7. THE System SHALL التحقق من صحة وتعقيم جميع عمليات رفع الملفات لمنع تنفيذ الملفات الضارة
8. THE System SHALL تعيين رؤوس HTTP آمنة بما في ذلك X-Frame-Options و X-Content-Type-Options و Content-Security-Policy
9. THE System SHALL تسجيل جميع محاولات المصادقة بما في ذلك الفاشلة لمراقبة الأمان
10. THE System SHALL انتهاء صلاحية رموز إعادة تعيين كلمة المرور بعد 60 دقيقة

