<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Office;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Governorate;
use App\Models\District;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 بدء إنشاء البيانات التجريبية...');

        // 1. إنشاء مكاتب تجريبية
        $this->createOffices();

        // 2. إنشاء اشتراكات تجريبية
        $this->createSubscriptions();

        // 3. إنشاء دفعات تجريبية
        $this->createPayments();

        $this->command->info('✅ تم إنشاء البيانات التجريبية بنجاح!');
        $this->command->newLine();
        $this->printSummary();
    }

    /**
     * إنشاء مكاتب تجريبية
     */
    private function createOffices(): void
    {
        $this->command->info('📍 إنشاء المكاتب التجريبية...');

        // التحقق من وجود مكاتب مسبقاً
        if (Office::count() >= 3) {
            $this->command->warn('  ⚠ المكاتب موجودة مسبقاً - تم التخطي');
            $this->command->newLine();
            return;
        }

        $governorate = Governorate::first();
        $district = District::first();

        $offices = [
            [
                'name' => 'مكتب النجاح العقاري',
                'email' => 'success@example.com',
                'phone' => '777111222',
                'whatsapp_number' => '777111222',
                'description' => 'مكتب عقاري متخصص في بيع وتأجير العقارات السكنية والتجارية',
                'status' => 'active',
            ],
            [
                'name' => 'مكتب الأمل للعقارات',
                'email' => 'amal@example.com',
                'phone' => '777333444',
                'whatsapp_number' => '777333444',
                'description' => 'نوفر أفضل العقارات بأسعار مناسبة',
                'status' => 'active',
            ],
            [
                'name' => 'مكتب الرؤية العقارية',
                'email' => 'vision@example.com',
                'phone' => '777555666',
                'whatsapp_number' => '777555666',
                'description' => 'خبرة 10 سنوات في السوق العقاري',
                'status' => 'active',
            ],
        ];

        foreach ($offices as $officeData) {
            Office::create([
                'name' => $officeData['name'],
                'slug' => \Illuminate\Support\Str::slug($officeData['name']),
                'email' => $officeData['email'],
                'phone' => $officeData['phone'],
                'whatsapp_number' => $officeData['whatsapp_number'],
                'description' => $officeData['description'],
                'governorate_id' => $governorate->id,
                'district_id' => $district->id,
                'address' => 'شارع الستين - صنعاء',
                'status' => $officeData['status'],
                'is_verified' => true,
                'verification_date' => now(),
                'rating' => rand(35, 50) / 10, // 3.5 - 5.0
                'total_ratings' => rand(10, 50),
                'total_properties' => 0,
                'total_views' => rand(100, 1000),
                'created_by' => 1,
            ]);

            $this->command->info("  ✓ تم إنشاء: {$officeData['name']}");
        }

        $this->command->newLine();
    }

    /**
     * إنشاء اشتراكات تجريبية
     */
    private function createSubscriptions(): void
    {
        $this->command->info('📋 إنشاء الاشتراكات التجريبية...');

        $offices = Office::all();
        $plans = Plan::where('slug', '!=', 'free')->get();

        // سيناريو 1: اشتراك نشط (تم تفعيله)
        $office1 = $offices[0];
        $plan1 = $plans->where('slug', 'basic')->first();
        
        $subscription1 = Subscription::create([
            'office_id' => $office1->id,
            'plan_id' => $plan1->id,
            'billing_period' => 'monthly',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
            'notes' => 'اشتراك نشط - تم التفعيل',
            'created_by' => 1,
        ]);

        $this->command->info("  ✓ اشتراك نشط: {$office1->name} - {$plan1->name}");

        // سيناريو 2: اشتراك معلق (بانتظار الدفع)
        if ($offices->count() > 1) {
            $office2 = $offices[1];
            $plan2 = $plans->where('slug', 'enterprise')->first() ?? $plans->first();
            
            if ($plan2) {
                $subscription2 = Subscription::create([
                    'office_id' => $office2->id,
                    'plan_id' => $plan2->id,
                    'billing_period' => 'quarterly',
                    'start_date' => now(),
                    'end_date' => now()->addMonths(3),
                    'status' => 'pending',
                    'notes' => 'اشتراك معلق - بانتظار تأكيد الدفع',
                    'created_by' => 1,
                ]);

                $this->command->info("  ✓ اشتراك معلق: {$office2->name} - {$plan2->name}");
            }
        }

        // سيناريو 3: اشتراك معلق آخر
        if ($offices->count() > 2) {
            $office3 = $offices[2];
            $plan3 = $plans->where('slug', 'basic')->first() ?? $plans->first();
            
            if ($plan3) {
                $subscription3 = Subscription::create([
                    'office_id' => $office3->id,
                    'plan_id' => $plan3->id,
                    'billing_period' => 'monthly',
                    'start_date' => now(),
                    'end_date' => now()->addMonth(),
                    'status' => 'pending',
                    'notes' => 'اشتراك جديد - بانتظار الدفع',
                    'created_by' => 1,
                ]);

                $this->command->info("  ✓ اشتراك معلق: {$office3->name} - {$plan3->name}");
            }
        }

        $this->command->newLine();
    }

    /**
     * إنشاء دفعات تجريبية
     */
    private function createPayments(): void
    {
        $this->command->info('💳 إنشاء الدفعات التجريبية...');

        $subscriptions = Subscription::all();

        // دفعة 1: مؤكدة (للاشتراك النشط)
        $subscription1 = $subscriptions->where('status', 'active')->first();
        if ($subscription1) {
            $plan1 = $subscription1->plan;
            $amount1 = $plan1->getPriceForPeriod($subscription1->billing_period);

            Payment::create([
                'office_id' => $subscription1->office_id,
                'subscription_id' => $subscription1->id,
                'plan_id' => $subscription1->plan_id,
                'billing_period' => $subscription1->billing_period,
                'amount' => $amount1,
                'payment_method' => 'bank_transfer',
                'payment_date' => now()->subDays(2),
                'payment_status' => 'confirmed',
                'confirmed_by' => 1,
                'confirmed_at' => now()->subDays(1),
                'created_by' => 1,
            ]);

            $this->command->info("  ✓ دفعة مؤكدة: {$subscription1->office->name} - {$amount1} ريال");
        }

        // دفعة 2: معلقة (للاشتراك المعلق الأول)
        $subscription2 = $subscriptions->where('status', 'pending')->first();
        if ($subscription2) {
            $plan2 = $subscription2->plan;
            $amount2 = $plan2->getPriceForPeriod($subscription2->billing_period);

            Payment::create([
                'office_id' => $subscription2->office_id,
                'subscription_id' => $subscription2->id,
                'plan_id' => $subscription2->plan_id,
                'billing_period' => $subscription2->billing_period,
                'amount' => $amount2,
                'payment_method' => 'bank_transfer',
                'payment_date' => now(),
                'payment_status' => 'pending',
                'created_by' => 1,
            ]);

            $this->command->info("  ✓ دفعة معلقة: {$subscription2->office->name} - {$amount2} ريال");
        }

        // دفعة 3: معلقة (للاشتراك المعلق الثاني)
        $subscription3 = $subscriptions->where('status', 'pending')->skip(1)->first();
        if ($subscription3) {
            $plan3 = $subscription3->plan;
            $amount3 = $plan3->getPriceForPeriod($subscription3->billing_period);

            Payment::create([
                'office_id' => $subscription3->office_id,
                'subscription_id' => $subscription3->id,
                'plan_id' => $subscription3->plan_id,
                'billing_period' => $subscription3->billing_period,
                'amount' => $amount3,
                'payment_method' => 'cash',
                'payment_date' => now(),
                'payment_status' => 'pending',
                'created_by' => 1,
            ]);

            $this->command->info("  ✓ دفعة معلقة: {$subscription3->office->name} - {$amount3} ريال");
        }

        // دفعة 4: مرفوضة (مثال)
        if ($subscription2) {
            $plan2 = $subscription2->plan;
            $amount2 = $plan2->getPriceForPeriod($subscription2->billing_period);

            Payment::create([
                'office_id' => $subscription2->office_id,
                'subscription_id' => null, // دفعة قديمة مرفوضة
                'plan_id' => $subscription2->plan_id,
                'billing_period' => $subscription2->billing_period,
                'amount' => $amount2,
                'payment_method' => 'bank_transfer',
                'payment_date' => now()->subDays(5),
                'payment_status' => 'rejected',
                'rejection_reason' => 'إيصال الدفع غير واضح - يرجى إعادة الإرسال',
                'created_by' => 1,
            ]);

            $this->command->info("  ✓ دفعة مرفوضة: {$subscription2->office->name} - {$amount2} ريال");
        }

        $this->command->newLine();
    }

    /**
     * طباعة ملخص البيانات المنشأة
     */
    private function printSummary(): void
    {
        $this->command->info('📊 ملخص البيانات التجريبية:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $officesCount = Office::count();
        $subscriptionsCount = Subscription::count();
        $activeSubscriptions = Subscription::where('status', 'active')->count();
        $pendingSubscriptions = Subscription::where('status', 'pending')->count();
        $paymentsCount = Payment::count();
        $pendingPayments = Payment::where('payment_status', 'pending')->count();
        $confirmedPayments = Payment::where('payment_status', 'confirmed')->count();
        $rejectedPayments = Payment::where('payment_status', 'rejected')->count();

        $this->command->table(
            ['العنصر', 'العدد'],
            [
                ['المكاتب', $officesCount],
                ['الاشتراكات (الإجمالي)', $subscriptionsCount],
                ['  - نشط', $activeSubscriptions],
                ['  - معلق', $pendingSubscriptions],
                ['الدفعات (الإجمالي)', $paymentsCount],
                ['  - معلقة', $pendingPayments],
                ['  - مؤكدة', $confirmedPayments],
                ['  - مرفوضة', $rejectedPayments],
            ]
        );

        $this->command->newLine();
        $this->command->info('🎯 السيناريوهات المتاحة للاختبار:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('1. ✅ اشتراك نشط - يمكن عرضه وتجديده');
        $this->command->info('2. ⏳ اشتراكات معلقة - يمكن تفعيلها بعد تأكيد الدفع');
        $this->command->info('3. 💳 دفعات معلقة - يمكن تأكيدها أو رفضها');
        $this->command->info('4. ✅ دفعة مؤكدة - للمراجعة');
        $this->command->info('5. ❌ دفعة مرفوضة - للمراجعة');
        $this->command->newLine();
        
        $this->command->info('🚀 الآن يمكنك:');
        $this->command->info('  • تسجيل الدخول: http://127.0.0.1:8000/login');
        $this->command->info('  • البريد: admin@aqar.com');
        $this->command->info('  • كلمة المرور: password');
        $this->command->newLine();
        
        $this->command->info('📋 اختبر:');
        $this->command->info('  1. عرض المكاتب → يجب أن تظهر 3 مكاتب');
        $this->command->info('  2. عرض الاشتراكات → يجب أن تظهر 3 اشتراكات (1 نشط، 2 معلق)');
        $this->command->info('  3. عرض الدفعات المعلقة → يجب أن تظهر 2 دفعة');
        $this->command->info('  4. تأكيد دفعة معلقة → يجب أن يتفعل الاشتراك تلقائياً ✅');
        $this->command->info('  5. عرض تاريخ الدفعات → يجب أن تظهر 4 دفعات');
    }
}
