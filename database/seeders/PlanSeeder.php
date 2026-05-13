<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;
use Illuminate\Support\Str;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'مجاني',
                'slug' => 'free',
                'description' => 'باقة مجانية للتجربة - مناسبة للمكاتب الصغيرة',
                'price_monthly' => 0,
                'price_quarterly' => 0,
                'price_semi_annual' => 0,
                'price_annual' => 0,
                'max_properties' => 5,
                'max_employees' => 1,
                'trial_days' => 0,
                'features' => [
                    'حد أقصى 5 عقارات',
                    'موظف واحد فقط (صاحب المكتب)',
                    'أولوية منخفضة في نتائج البحث',
                    'دعم فني محدود',
                ],
                'priority_level' => 1,
                'is_active' => true,
                'is_visible' => true,
            ],
            [
                'name' => 'أساسي',
                'slug' => 'basic',
                'description' => 'باقة أساسية للمكاتب المتوسطة',
                'price_monthly' => 50000, // 50 ألف ريال يمني
                'price_quarterly' => 135000, // خصم 10%
                'price_semi_annual' => 255000, // خصم 15%
                'price_annual' => 480000, // خصم 20%
                'max_properties' => 50,
                'max_employees' => 3,
                'trial_days' => 7,
                'features' => [
                    'حد أقصى 50 عقار',
                    'حتى 3 موظفين',
                    'أولوية متوسطة في نتائج البحث',
                    '7 أيام تجربة مجانية',
                    'دعم فني عبر الواتساب',
                    'إحصائيات أساسية',
                ],
                'priority_level' => 3,
                'is_active' => true,
                'is_visible' => true,
            ],
            [
                'name' => 'احترافي',
                'slug' => 'pro',
                'description' => 'باقة احترافية للمكاتب الكبيرة',
                'price_monthly' => 150000, // 150 ألف ريال يمني
                'price_quarterly' => 405000, // خصم 10%
                'price_semi_annual' => 765000, // خصم 15%
                'price_annual' => 1440000, // خصم 20%
                'max_properties' => 200,
                'max_employees' => 10,
                'trial_days' => 14,
                'features' => [
                    'حد أقصى 200 عقار',
                    'حتى 10 موظفين',
                    'أولوية عالية في نتائج البحث',
                    '14 يوم تجربة مجانية',
                    'دعم فني مخصص',
                    'إحصائيات متقدمة',
                    'تقارير شهرية',
                    'شارة "مكتب موثوق"',
                ],
                'priority_level' => 7,
                'is_active' => true,
                'is_visible' => true,
            ],
            [
                'name' => 'مؤسسات',
                'slug' => 'enterprise',
                'description' => 'باقة مخصصة للمؤسسات العقارية الكبرى',
                'price_monthly' => 500000, // 500 ألف ريال يمني
                'price_quarterly' => 1350000, // خصم 10%
                'price_semi_annual' => 2550000, // خصم 15%
                'price_annual' => 4800000, // خصم 20%
                'max_properties' => 0, // غير محدود
                'max_employees' => 0, // غير محدود
                'trial_days' => 30,
                'features' => [
                    'عقارات غير محدودة',
                    'موظفين غير محدودين',
                    'أولوية قصوى في نتائج البحث',
                    '30 يوم تجربة مجانية',
                    'دعم فني على مدار الساعة',
                    'إحصائيات وتقارير متقدمة',
                    'مدير حساب مخصص',
                    'شارة "مكتب معتمد"',
                    'إعلانات مميزة',
                    'API مخصص',
                ],
                'priority_level' => 10,
                'is_active' => true,
                'is_visible' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }

        $this->command->info('✅ تم إنشاء 4 باقات بنجاح');
    }
}
