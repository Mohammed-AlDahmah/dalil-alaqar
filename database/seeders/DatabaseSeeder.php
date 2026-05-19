<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;
use App\Models\District;
use App\Models\Neighborhood;
use App\Models\Plan;
use App\Models\Office;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\PropertyType;
use App\Models\OfferType;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Complaint;
use App\Models\Advertisement;
use App\Models\Promotion;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    /**
     * تشغيل جميع Seeders لقاعدة البيانات
     *
     * هذا الـ Seeder يقوم بإنشاء بيانات تجريبية كاملة ومترابطة للنظام:
     * - الأدوار والصلاحيات (Roles & Permissions)
     * - المستخدمين الإداريين (Admin Users)
     * - المواقع الجغرافية (Governorates, Districts, Neighborhoods)
     * - الباقات (Plans)
     * - أنواع العقارات والعروض (Property Types, Offer Types)
     * - المكاتب العقارية (Offices)
     * - الاشتراكات والمدفوعات (Subscriptions, Payments)
     * - العقارات وصورها (Properties, Property Images)
     * - مستخدمي المكاتب (Office Users: Owners, Managers, Employees)
     */
    public function run(): void
    {
        $this->printHeader();

        // ═══════════════════════════════════════════════════════════
        // المرحلة 1: النظام الأساسي (Core System)
        // ═══════════════════════════════════════════════════════════

        $this->printSection('المرحلة 1: النظام الأساسي');

        // 1.1 الأدوار والصلاحيات
        $this->printStep('1.1', 'إنشاء الأدوار والصلاحيات');
        $this->call(RolesPermissionsSeeder::class);

        // 1.2 المستخدمين الإداريين
        $this->printStep('1.2', 'إنشاء المستخدمين الإداريين');
        $this->call(UsersSeeder::class);

        // ═══════════════════════════════════════════════════════════
        // المرحلة 2: البيانات التجريبية الشاملة
        // ═══════════════════════════════════════════════════════════

        $this->printSection('المرحلة 2: البيانات التجريبية');

        // 2.1 البيانات الأساسية والمكاتب
        $this->printStep('2.1', 'إنشاء البيانات التجريبية الشاملة');
        $this->call(ComprehensiveTestDataSeeder::class);

        // ═══════════════════════════════════════════════════════════
        // المرحلة 3: البيانات الإضافية
        // ═══════════════════════════════════════════════════════════

        $this->printSection('المرحلة 3: البيانات الإضافية');

        // 3.1 المحادثات والرسائل
        $this->printStep('3.1', 'إنشاء المحادثات والرسائل');
        $this->call(ConversationSeeder::class);

        // 3.2 الشكاوى والمقترحات
        $this->printStep('3.2', 'إنشاء الشكاوى والمقترحات');
        $this->call(ComplaintSeeder::class);

        // 3.3 الإعلانات
        $this->printStep('3.3', 'إنشاء الإعلانات');
        $this->call(AdvertisementSeeder::class);

        // 3.4 العروض الترويجية
        $this->printStep('3.4', 'إنشاء العروض الترويجية');
        $this->call(PromotionSeeder::class);

        // 3.5 التقييمات
        $this->printStep('3.5', 'إنشاء التقييمات');
        $this->call(ReviewSeeder::class);

        // ═══════════════════════════════════════════════════════════
        // الملخص النهائي
        // ═══════════════════════════════════════════════════════════

        $this->printFooter();
    }

    /**
     * طباعة رأس الصفحة
     */
    private function printHeader(): void
    {
        $this->command->newLine();
        $this->command->info('╔═══════════════════════════════════════════════════════════════╗');
        $this->command->info('║                                                               ║');
        $this->command->info('║           🏢 نظام إدارة العقارات - Database Seeder          ║');
        $this->command->info('║                                                               ║');
        $this->command->info('║                    الإصدار: v2.3                             ║');
        $this->command->info('║                    التاريخ: 2026-05-14                       ║');
        $this->command->info('║                                                               ║');
        $this->command->info('╚═══════════════════════════════════════════════════════════════╝');
        $this->command->newLine();
    }

    /**
     * طباعة عنوان قسم
     */
    private function printSection(string $title): void
    {
        $this->command->newLine();
        $this->command->info('═══════════════════════════════════════════════════════════════');
        $this->command->info("  {$title}");
        $this->command->info('═══════════════════════════════════════════════════════════════');
        $this->command->newLine();
    }

    /**
     * طباعة خطوة
     */
    private function printStep(string $number, string $description): void
    {
        $this->command->info("  [{$number}] {$description}...");
    }

    /**
     * طباعة تذييل الصفحة مع الملخص
     */
    private function printFooter(): void
    {
        $this->command->newLine();
        $this->command->info('═══════════════════════════════════════════════════════════════');
        $this->command->info('  ✅ تم إنشاء جميع البيانات بنجاح!');
        $this->command->info('═══════════════════════════════════════════════════════════════');
        $this->command->newLine();

        // إحصائيات البيانات
        $this->printStatistics();

        // بيانات تسجيل الدخول
        $this->printLoginCredentials();

        // ملاحظات مهمة
        $this->printImportantNotes();
    }

    /**
     * طباعة إحصائيات البيانات
     */
    private function printStatistics(): void
    {
        $this->command->info('📊 إحصائيات البيانات المُنشأة:');
        $this->command->info('───────────────────────────────────────────────────────────────');

        // النظام الأساسي
        $this->command->info('  🔐 النظام الأساسي:');
        $this->command->info('     • الأدوار: ' . \Spatie\Permission\Models\Role::count());
        $this->command->info('     • الصلاحيات: ' . \Spatie\Permission\Models\Permission::count());
        $this->command->info('     • المستخدمين الإداريين: ' . User::where('user_type', 'admin')->count());

        // المواقع الجغرافية
        $this->command->info('  📍 المواقع الجغرافية:');
        $this->command->info('     • المحافظات: ' . Governorate::count());
        $this->command->info('     • المديريات: ' . District::count());
        $this->command->info('     • الأحياء: ' . Neighborhood::count());

        // الباقات والأنواع
        $this->command->info('  📦 الباقات والأنواع:');
        $this->command->info('     • الباقات: ' . Plan::count());
        $this->command->info('     • أنواع العقارات: ' . PropertyType::count());
        $this->command->info('     • أنواع العروض: ' . OfferType::count());

        // المكاتب والاشتراكات
        $this->command->info('  🏢 المكاتب والاشتراكات:');
        $this->command->info('     • المكاتب: ' . Office::count());
        $this->command->info('     • الاشتراكات: ' . Subscription::count());
        $this->command->info('     • المدفوعات: ' . Payment::count());
        $this->command->info('     • مستخدمي المكاتب: ' . User::where('user_type', 'office_owner')->count());

        // العقارات
        $this->command->info('  🏘️ العقارات:');
        $this->command->info('     • العقارات: ' . Property::count());
        $this->command->info('     • صور العقارات: ' . PropertyImage::count());

        // المحادثات والتفاعل
        $this->command->info('  💬 المحادثات والتفاعل:');
        $this->command->info('     • المحادثات: ' . Conversation::count());
        $this->command->info('     • الرسائل: ' . Message::count());
        $this->command->info('     • الشكاوى: ' . Complaint::count());
        $this->command->info('     • الإعلانات: ' . Advertisement::count());
        $this->command->info('     • العروض الترويجية: ' . Promotion::count());
        $this->command->info('     • التقييمات: ' . Review::count());

        $this->command->info('───────────────────────────────────────────────────────────────');
        $this->command->newLine();
    }

    /**
     * طباعة بيانات تسجيل الدخول
     */
    private function printLoginCredentials(): void
    {
        $this->command->info('🔐 بيانات تسجيل الدخول:');
        $this->command->info('───────────────────────────────────────────────────────────────');

        $this->command->info('  👨‍💼 لوحة التحكم الإدارية:');
        $this->command->info('     URL: http://localhost:8000/admin/login');
        $this->command->newLine();
        $this->command->info('     • Super Admin:');
        $this->command->info('       Email: admin@aqar.com');
        $this->command->info('       Password: password');
        $this->command->newLine();
        $this->command->info('     • Admin:');
        $this->command->info('       Email: admin2@aqar.com');
        $this->command->info('       Password: password');
        $this->command->newLine();
        $this->command->info('     • Manager:');
        $this->command->info('       Email: manager@aqar.com');
        $this->command->info('       Password: password');
        $this->command->newLine();
        $this->command->info('     • Editor:');
        $this->command->info('       Email: editor@aqar.com');
        $this->command->info('       Password: password');
        $this->command->newLine();
        $this->command->info('     • Data Entry:');
        $this->command->info('       Email: dataentry@aqar.com');
        $this->command->info('       Password: password');
        $this->command->newLine();
        $this->command->info('     • Viewer:');
        $this->command->info('       Email: viewer@aqar.com');
        $this->command->info('       Password: password');

        $this->command->newLine();
        $this->command->info('  📱 API للمكاتب:');
        $this->command->info('     Base URL: http://localhost:8000/api/office');
        $this->command->info('     Postman Collection: Aqar-Office-API-v2.3.postman_collection.json');
        $this->command->newLine();
        $this->command->info('     • مكتب العقارات الذهبية:');
        $this->command->info('       Email: العقارات-الذهبية@example.com');
        $this->command->info('       Password: password');

        $this->command->info('───────────────────────────────────────────────────────────────');
        $this->command->newLine();
    }

    /**
     * طباعة ملاحظات مهمة
     */
    private function printImportantNotes(): void
    {
        $this->command->info('📝 ملاحظات مهمة:');
        $this->command->info('───────────────────────────────────────────────────────────────');
        $this->command->info('  1. جميع كلمات المرور: password');
        $this->command->info('  2. تم إنشاء ' . Office::count() . ' مكاتب عقارية بحسابات جاهزة');
        $this->command->info('  3. تم إنشاء ' . Property::count() . ' عقار موزعة على المكاتب');
        $this->command->info('  4. الاشتراكات النشطة: ' . Subscription::where('status', 'active')->count());
        $this->command->info('  5. المدفوعات المعلقة: ' . Payment::where('payment_status', 'pending')->count());
        $this->command->info('  6. للاختبار: استخدم Postman Collection المرفق');
        $this->command->info('  7. التوثيق: راجع مجلد docs/ للمزيد من المعلومات');
        $this->command->info('───────────────────────────────────────────────────────────────');
        $this->command->newLine();

        $this->command->info('╔═══════════════════════════════════════════════════════════════╗');
        $this->command->info('║                                                               ║');
        $this->command->info('║                  🎉 النظام جاهز للاستخدام!                  ║');
        $this->command->info('║                                                               ║');
        $this->command->info('╚═══════════════════════════════════════════════════════════════╝');
        $this->command->newLine();
    }
}
