<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;
use App\Models\District;
use App\Models\Area;
use App\Models\Plan;
use App\Models\Office;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\PropertyType;
use App\Models\OfferType;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ComprehensiveTestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 بدء إنشاء البيانات التجريبية المترابطة...');

        // 1. المواقع الجغرافية (Locations)
        $this->command->info('📍 إنشاء المواقع الجغرافية...');
        $locations = $this->createLocations();

        // 2. الباقات (Plans)
        $this->command->info('📦 إنشاء الباقات...');
        $plans = $this->createPlans();

        // 3. أنواع العقارات (Property Types)
        $this->command->info('🏠 إنشاء أنواع العقارات...');
        $propertyTypes = $this->createPropertyTypes();

        // 4. أنواع العروض (Offer Types)
        $this->command->info('💼 إنشاء أنواع العروض...');
        $offerTypes = $this->createOfferTypes();

        // 5. المكاتب العقارية (Offices)
        $this->command->info('🏢 إنشاء المكاتب العقارية...');
        $offices = $this->createOffices($locations, $plans);

        // 6. الاشتراكات (Subscriptions)
        $this->command->info('📝 إنشاء الاشتراكات...');
        $subscriptions = $this->createSubscriptions($offices, $plans);

        // 7. المدفوعات (Payments)
        $this->command->info('💰 إنشاء المدفوعات...');
        $adminUser = User::where('email', 'admin@aqar.com')->first();
        $this->createPayments($subscriptions, $adminUser);

        // 8. العقارات (Properties)
        $this->command->info('🏘️ إنشاء العقارات...');
        $this->createProperties($offices, $locations, $propertyTypes, $offerTypes);

        $this->command->info('✅ تم إنشاء جميع البيانات التجريبية بنجاح!');
        $this->printSummary();
    }

    /**
     * إنشاء المواقع الجغرافية (محافظات > مديريات > مناطق)
     */
    private function createLocations(): array
    {
        $locations = [];

        // محافظة صنعاء
        $sanaa = Governorate::create([
            'name_ar' => 'صنعاء',
            'name_en' => 'Sanaa',
        ]);

        $sanaaDistricts = [
            ['name_ar' => 'الصافية', 'name_en' => 'Al-Safiyah'],
            ['name_ar' => 'شعوب', 'name_en' => 'Shuaub'],
            ['name_ar' => 'الثورة', 'name_en' => 'Al-Thawra'],
        ];

        foreach ($sanaaDistricts as $districtData) {
            $district = District::create([
                'name_ar' => $districtData['name_ar'],
                'name_en' => $districtData['name_en'],
                'governorate_id' => $sanaa->id,
            ]);

            // إنشاء 3 مناطق لكل مديرية
            for ($i = 1; $i <= 3; $i++) {
                Area::create([
                    'name_ar' => "منطقة {$districtData['name_ar']} {$i}",
                    'name_en' => "{$districtData['name_en']} Area {$i}",
                    'district_id' => $district->id,
                ]);
            }

            $locations[$sanaa->id]['districts'][] = $district;
        }

        // محافظة عدن
        $aden = Governorate::create([
            'name_ar' => 'عدن',
            'name_en' => 'Aden',
        ]);

        $adenDistricts = [
            ['name_ar' => 'كريتر', 'name_en' => 'Crater'],
            ['name_ar' => 'المعلا', 'name_en' => 'Al-Mualla'],
        ];

        foreach ($adenDistricts as $districtData) {
            $district = District::create([
                'name_ar' => $districtData['name_ar'],
                'name_en' => $districtData['name_en'],
                'governorate_id' => $aden->id,
            ]);

            for ($i = 1; $i <= 3; $i++) {
                Area::create([
                    'name_ar' => "منطقة {$districtData['name_ar']} {$i}",
                    'name_en' => "{$districtData['name_en']} Area {$i}",
                    'district_id' => $district->id,
                ]);
            }

            $locations[$aden->id]['districts'][] = $district;
        }

        // محافظة تعز
        $taiz = Governorate::create([
            'name_ar' => 'تعز',
            'name_en' => 'Taiz',
        ]);

        $taizDistricts = [
            ['name_ar' => 'القاهرة', 'name_en' => 'Al-Qahira'],
            ['name_ar' => 'صالة', 'name_en' => 'Salah'],
        ];

        foreach ($taizDistricts as $districtData) {
            $district = District::create([
                'name_ar' => $districtData['name_ar'],
                'name_en' => $districtData['name_en'],
                'governorate_id' => $taiz->id,
            ]);

            for ($i = 1; $i <= 3; $i++) {
                Area::create([
                    'name_ar' => "منطقة {$districtData['name_ar']} {$i}",
                    'name_en' => "{$districtData['name_en']} Area {$i}",
                    'district_id' => $district->id,
                ]);
            }

            $locations[$taiz->id]['districts'][] = $district;
        }

        $locations['governorates'] = [$sanaa, $aden, $taiz];

        return $locations;
    }

    /**
     * إنشاء الباقات
     */
    private function createPlans(): array
    {
        $plans = [];

        // باقة Basic
        $plans[] = Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'description' => 'باقة مناسبة للمكاتب الصغيرة',
            'price_monthly' => 10000,
            'price_quarterly' => 27000,
            'price_semi_annual' => 50000,
            'price_annual' => 96000,
            'max_properties' => 50,
            'max_employees' => 2,
            'trial_days' => 7,
            'features' => [
                'عرض 50 عقار',
                'موظفين اثنين',
                'دعم فني أساسي',
                'تقارير شهرية',
            ],
            'priority_level' => 1,
            'is_active' => true,
            'is_visible' => true,
        ]);

        // باقة Professional
        $plans[] = Plan::create([
            'name' => 'Professional',
            'slug' => 'professional',
            'description' => 'باقة مناسبة للمكاتب المتوسطة',
            'price_monthly' => 25000,
            'price_quarterly' => 67500,
            'price_semi_annual' => 125000,
            'price_annual' => 240000,
            'max_properties' => 200,
            'max_employees' => 5,
            'trial_days' => 14,
            'features' => [
                'عرض 200 عقار',
                '5 موظفين',
                'دعم فني متقدم',
                'تقارير أسبوعية',
                'أولوية في نتائج البحث',
            ],
            'priority_level' => 5,
            'is_active' => true,
            'is_visible' => true,
        ]);

        // باقة Enterprise
        $plans[] = Plan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise',
            'description' => 'باقة مناسبة للمكاتب الكبيرة',
            'price_monthly' => 50000,
            'price_quarterly' => 135000,
            'price_semi_annual' => 250000,
            'price_annual' => 480000,
            'max_properties' => 0, // غير محدود
            'max_employees' => 20,
            'trial_days' => 30,
            'features' => [
                'عقارات غير محدودة',
                '20 موظف',
                'دعم فني VIP',
                'تقارير يومية',
                'أولوية قصوى في البحث',
                'صفحة مخصصة',
            ],
            'priority_level' => 10,
            'is_active' => true,
            'is_visible' => true,
        ]);

        // باقة VIP (مخفية)
        $plans[] = Plan::create([
            'name' => 'VIP',
            'slug' => 'vip',
            'description' => 'باقة خاصة للعملاء المميزين',
            'price_monthly' => 100000,
            'price_quarterly' => 270000,
            'price_semi_annual' => 500000,
            'price_annual' => 960000,
            'max_properties' => 0,
            'max_employees' => 0,
            'trial_days' => 60,
            'features' => [
                'كل مميزات Enterprise',
                'موظفين غير محدود',
                'مدير حساب مخصص',
                'تسويق مجاني',
            ],
            'priority_level' => 15,
            'is_active' => true,
            'is_visible' => false, // مخفية
        ]);

        return $plans;
    }

    /**
     * إنشاء أنواع العقارات
     */
    private function createPropertyTypes(): array
    {
        $types = [
            ['name' => 'شقة', 'icon' => '🏢', 'order' => 1],
            ['name' => 'فيلا', 'icon' => '🏠', 'order' => 2],
            ['name' => 'أرض', 'icon' => '🏞️', 'order' => 3],
            ['name' => 'محل تجاري', 'icon' => '🏪', 'order' => 4],
            ['name' => 'مكتب', 'icon' => '🏢', 'order' => 5],
            ['name' => 'مزرعة', 'icon' => '🌾', 'order' => 6],
        ];

        $propertyTypes = [];
        foreach ($types as $type) {
            $propertyTypes[] = PropertyType::create($type);
        }

        return $propertyTypes;
    }

    /**
     * إنشاء أنواع العروض
     */
    private function createOfferTypes(): array
    {
        return [
            OfferType::create(['name' => 'للبيع']),
            OfferType::create(['name' => 'للإيجار']),
            OfferType::create(['name' => 'للبيع أو الإيجار']),
        ];
    }

    /**
     * إنشاء المكاتب العقارية
     */
    private function createOffices(array $locations, array $plans): array
    {
        $offices = [];
        $governorates = $locations['governorates'];

        $officeNames = [
            'العقارات الذهبية',
            'العقارات الفضية',
            'العقارات البرونزية',
            'العقارات الماسية',
            'العقارات الملكية',
            'العقارات الحديثة',
            'العقارات المتميزة',
            'العقارات الراقية',
        ];

        foreach ($officeNames as $index => $name) {
            $governorate = $governorates[$index % count($governorates)];
            $district = $locations[$governorate->id]['districts'][0];

            $offices[] = Office::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'email' => Str::slug($name) . '@example.com',
                'phone' => '777' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'whatsapp_number' => '777' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'commercial_license' => 'CL-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                'description' => "مكتب {$name} - نقدم أفضل الخدمات العقارية",
                'governorate_id' => $governorate->id,
                'district_id' => $district->id,
                'address' => "شارع الجمهورية، {$district->name_ar}",
                'latitude' => 15.3694 + ($index * 0.01),
                'longitude' => 44.1910 + ($index * 0.01),
                'is_verified' => $index < 6, // أول 6 مكاتب موثقة
                'verification_date' => $index < 6 ? now() : null,
                'rating' => 4.0 + ($index * 0.1),
                'total_ratings' => rand(10, 100),
                'total_properties' => 0, // سيتم تحديثه لاحقاً
                'total_views' => rand(100, 1000),
                'status' => 'active',
            ]);
        }

        return $offices;
    }

    /**
     * إنشاء الاشتراكات
     */
    private function createSubscriptions(array $offices, array $plans): array
    {
        $subscriptions = [];

        foreach ($offices as $index => $office) {
            // توزيع الباقات بشكل متنوع
            $planIndex = $index % count($plans);
            $plan = $plans[$planIndex];

            $billingPeriods = ['monthly', 'quarterly', 'semi_annual', 'annual'];
            $billingPeriod = $billingPeriods[$index % count($billingPeriods)];

            $startDate = now()->subDays(rand(10, 60));
            $endDate = match($billingPeriod) {
                'monthly' => $startDate->copy()->addMonth(),
                'quarterly' => $startDate->copy()->addMonths(3),
                'semi_annual' => $startDate->copy()->addMonths(6),
                'annual' => $startDate->copy()->addYear(),
            };

            // معظم الاشتراكات نشطة، بعضها pending
            $status = $index < 6 ? 'active' : ($index < 7 ? 'pending' : 'active');

            $subscription = Subscription::create([
                'office_id' => $office->id,
                'plan_id' => $plan->id,
                'billing_period' => $billingPeriod,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'trial_ends_at' => $plan->trial_days > 0 ? $startDate->copy()->addDays($plan->trial_days) : null,
                'status' => $status,
                'notes' => "اشتراك {$office->name} في باقة {$plan->name}",
            ]);

            // تحديث معلومات المكتب
            if ($status === 'active') {
                $office->update([
                    'subscription_type' => $plan->name,
                    'subscription_start_date' => $startDate,
                    'subscription_end_date' => $endDate,
                    'max_properties' => $plan->max_properties,
                ]);
            }

            $subscriptions[] = $subscription;
        }

        return $subscriptions;
    }

    /**
     * إنشاء المدفوعات
     */
    private function createPayments(array $subscriptions, $adminUser = null): void
    {
        foreach ($subscriptions as $subscription) {
            $amount = $subscription->plan->getPriceForPeriod($subscription->billing_period);

            // معظم المدفوعات مؤكدة، بعضها معلقة
            $status = $subscription->status === 'active' ? 'confirmed' : 'pending';

            Payment::create([
                'office_id' => $subscription->office_id,
                'subscription_id' => $subscription->id,
                'plan_id' => $subscription->plan_id,
                'billing_period' => $subscription->billing_period,
                'amount' => $amount,
                'payment_method' => ['bank_transfer', 'cash'][rand(0, 1)],
                'payment_date' => $subscription->start_date,
                'payment_status' => $status,
                'confirmed_by' => ($status === 'confirmed' && $adminUser) ? $adminUser->id : null,
                'confirmed_at' => $status === 'confirmed' ? $subscription->start_date : null,
            ]);
        }
    }

    /**
     * إنشاء العقارات
     */
    private function createProperties(array $offices, array $locations, array $propertyTypes, array $offerTypes): void
    {
        $governorates = $locations['governorates'];

        foreach ($offices as $office) {
            // فقط المكاتب النشطة تضيف عقارات
            if ($office->status !== 'active' || !$office->hasActiveSubscription()) {
                continue;
            }

            // عدد العقارات حسب الباقة
            $maxProperties = $office->max_properties == 0 ? 20 : min($office->max_properties, 20);
            $propertiesCount = rand(5, $maxProperties);

            for ($i = 0; $i < $propertiesCount; $i++) {
                $governorate = $governorates[rand(0, count($governorates) - 1)];
                $district = $locations[$governorate->id]['districts'][0];
                $area = Area::where('district_id', $district->id)->inRandomOrder()->first();

                $propertyType = $propertyTypes[rand(0, count($propertyTypes) - 1)];
                $offerType = $offerTypes[rand(0, count($offerTypes) - 1)];

                $property = Property::create([
                    'office_id' => $office->id,
                    'property_type_id' => $propertyType->id,
                    'offer_type_id' => $offerType->id,
                    'title' => "{$propertyType->name} {$offerType->name} في {$area->name_ar}",
                    'description' => "عقار مميز {$offerType->name} في منطقة {$area->name_ar}، {$district->name_ar}، {$governorate->name_ar}",
                    'price' => rand(50000, 5000000),
                    'price_negotiable' => rand(0, 1),
                    'governorate_id' => $governorate->id,
                    'district_id' => $district->id,
                    'area_id' => $area->id,
                    'address' => "شارع الجمهورية، {$area->name_ar}",
                    'latitude' => 15.3694 + (rand(-100, 100) / 1000),
                    'longitude' => 44.1910 + (rand(-100, 100) / 1000),
                    'status' => ['available', 'reserved', 'sold'][rand(0, 2)],
                    'views_count' => rand(10, 500),
                    'published_at' => now()->subDays(rand(1, 30)),
                ]);

                // إنشاء صور للعقار (2-5 صور)
                $imagesCount = rand(2, 5);
                for ($j = 0; $j < $imagesCount; $j++) {
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => "properties/property-{$property->id}-image-{$j}.jpg",
                        'is_primary' => $j === 0,
                        'order' => $j,
                    ]);
                }
            }

            // تحديث عدد العقارات في المكتب
            $office->update([
                'total_properties' => $office->properties()->count(),
            ]);
        }
    }

    /**
     * طباعة ملخص البيانات المُنشأة
     */
    private function printSummary(): void
    {
        $this->command->info('');
        $this->command->info('📊 ملخص البيانات المُنشأة:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('📍 المحافظات: ' . Governorate::count());
        $this->command->info('📍 المديريات: ' . District::count());
        $this->command->info('📍 المناطق: ' . Area::count());
        $this->command->info('📦 الباقات: ' . Plan::count());
        $this->command->info('🏢 المكاتب: ' . Office::count());
        $this->command->info('📝 الاشتراكات: ' . Subscription::count());
        $this->command->info('💰 المدفوعات: ' . Payment::count());
        $this->command->info('🏠 أنواع العقارات: ' . PropertyType::count());
        $this->command->info('💼 أنواع العروض: ' . OfferType::count());
        $this->command->info('🏘️ العقارات: ' . Property::count());
        $this->command->info('🖼️ صور العقارات: ' . PropertyImage::count());
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('');
    }
}
