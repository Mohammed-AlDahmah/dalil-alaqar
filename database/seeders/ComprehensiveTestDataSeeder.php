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
        $this->command->info('📍 إنشاء المواقع الجغرافية اليمنية...');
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

        // 5.5 مستخدمي المكاتب (Office Users)
        $this->command->info('👥 إنشاء مستخدمي المكاتب...');
        $this->createOfficeUsers($offices);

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
     * إنشاء المواقع الجغرافية اليمنية (محافظات > مديريات > أحياء)
     */
    private function createLocations(): array
    {
        $locations = [];
        $governorates = [];

        $yemenData = [
            'شبوة' => [
                'en' => 'Shabwah',
                'lat' => 15.3547,
                'lng' => 47.0137,
                'districts' => [
                    ['name_ar' => 'عتق', 'name_en' => 'Ataq', 'neighborhoods' => ['حي الروضة', 'حي النصر', 'حي الوحدة', 'حي السلام', 'حي الزهراء', 'حي المطار', 'حي الثورة', 'حي الجمهورية', 'حي التحرير', 'حي الشهيد']],
                    ['name_ar' => 'بيحان', 'name_en' => 'Bayhan', 'neighborhoods' => ['حي المركز', 'حي الجمهورية']],
                    ['name_ar' => 'عزان', 'name_en' => 'Azzan', 'neighborhoods' => ['حي المركز', 'حي الوحدة']],
                    ['name_ar' => 'حبان', 'name_en' => 'Habban', 'neighborhoods' => ['حي المركز', 'حي السلام']],
                    ['name_ar' => 'ميفعة', 'name_en' => 'Mayfaah', 'neighborhoods' => ['حي المركز', 'حي الشروق']],
                    ['name_ar' => 'رضوم', 'name_en' => 'Rudum', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'الصعيد', 'name_en' => 'Al-Saeed', 'neighborhoods' => ['حي المركز', 'حي النور']],
                    ['name_ar' => 'جردان', 'name_en' => 'Jardan', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'عرماء', 'name_en' => 'Arma', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'نصاب', 'name_en' => 'Nisab', 'neighborhoods' => ['حي المركز', 'حي الوحدة']],
                    ['name_ar' => 'الطلح', 'name_en' => 'Al-Talh', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'مرخة العليا', 'name_en' => 'Markha Al-Ulya', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'مرخة السفلى', 'name_en' => 'Markha Al-Sufla', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'الروضة', 'name_en' => 'Al-Rawdah', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'حطيب', 'name_en' => 'Hatib', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'دهر', 'name_en' => 'Dahr', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'العلياء', 'name_en' => 'Al-Alya', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'صنعاء' => [
                'en' => 'Sanaa',
                'lat' => 15.3694,
                'lng' => 44.1910,
                'districts' => [
                    ['name_ar' => 'معين', 'name_en' => 'Maeen', 'neighborhoods' => ['حي الأصبحي', 'حي بيت بوس', 'حي المطار']],
                    ['name_ar' => 'شعوب', 'name_en' => 'Shuaub', 'neighborhoods' => ['حي شعوب', 'حي الحصبة', 'حي الجراف']],
                    ['name_ar' => 'الصافية', 'name_en' => 'Al-Safiyah', 'neighborhoods' => ['حي الصافية', 'حي باب اليمن']],
                    ['name_ar' => 'التحرير', 'name_en' => 'Al-Tahrir', 'neighborhoods' => ['حي التحرير', 'حي الزبيري', 'حي القيادة']],
                    ['name_ar' => 'السبعين', 'name_en' => 'Al-Sabaeen', 'neighborhoods' => ['حي السبعين', 'حي الحي السياسي']],
                    ['name_ar' => 'بني الحارث', 'name_en' => 'Bani Al-Harith', 'neighborhoods' => ['حي سعوان', 'حي بيت عذران']],
                ],
            ],
            'عدن' => [
                'en' => 'Aden',
                'lat' => 12.7855,
                'lng' => 45.0187,
                'districts' => [
                    ['name_ar' => 'كريتر', 'name_en' => 'Crater', 'neighborhoods' => ['حي العيدروس', 'حي الطويلة', 'حي القلوعة']],
                    ['name_ar' => 'المعلا', 'name_en' => 'Al-Mualla', 'neighborhoods' => ['حي الشيخ عثمان', 'حي المعلا']],
                    ['name_ar' => 'التواهي', 'name_en' => 'Al-Tawahi', 'neighborhoods' => ['حي صيرة', 'حي الميناء']],
                    ['name_ar' => 'خور مكسر', 'name_en' => 'Khor Maksar', 'neighborhoods' => ['حي المطار', 'حي الممدارة']],
                    ['name_ar' => 'المنصورة', 'name_en' => 'Al-Mansoura', 'neighborhoods' => ['حي المنصورة', 'حي الشعب']],
                    ['name_ar' => 'الشيخ عثمان', 'name_en' => 'Sheikh Othman', 'neighborhoods' => ['حي الممدارة', 'حي المحاريق']],
                    ['name_ar' => 'دار سعد', 'name_en' => 'Dar Saad', 'neighborhoods' => ['حي البساتين', 'حي دار سعد']],
                    ['name_ar' => 'البريقة', 'name_en' => 'Al-Buraiqa', 'neighborhoods' => ['حي المصافي', 'حي البريقة']],
                ],
            ],
            'تعز' => [
                'en' => 'Taiz',
                'lat' => 13.5789,
                'lng' => 44.0219,
                'districts' => [
                    ['name_ar' => 'القاهرة', 'name_en' => 'Al-Qahirah', 'neighborhoods' => ['حي الجمهورية', 'حي النور', 'حي الثورة']],
                    ['name_ar' => 'المظفر', 'name_en' => 'Al-Mudhaffar', 'neighborhoods' => ['حي الحوبان', 'حي صالة']],
                    ['name_ar' => 'صالة', 'name_en' => 'Salah', 'neighborhoods' => ['حي صالة', 'حي الضبوعة']],
                    ['name_ar' => 'التربة', 'name_en' => 'Al-Turbah', 'neighborhoods' => ['حي المركز', 'حي السوق']],
                ],
            ],
            'حضرموت' => [
                'en' => 'Hadramaut',
                'lat' => 15.9541,
                'lng' => 48.9937,
                'districts' => [
                    ['name_ar' => 'المكلا', 'name_en' => 'Al-Mukalla', 'neighborhoods' => ['حي الديس', 'حي فوة', 'حي الشرج', 'حي بويش']],
                    ['name_ar' => 'سيئون', 'name_en' => 'Sayun', 'neighborhoods' => ['حي المركز', 'حي الحوطة', 'حي السلام']],
                    ['name_ar' => 'تريم', 'name_en' => 'Tarim', 'neighborhoods' => ['حي المركز', 'حي العيدروس']],
                    ['name_ar' => 'شبام', 'name_en' => 'Shibam', 'neighborhoods' => ['حي المركز', 'حي القديمة']],
                    ['name_ar' => 'الشحر', 'name_en' => 'Al-Shihr', 'neighborhoods' => ['حي المركز', 'حي الميناء']],
                ],
            ],
            'إب' => [
                'en' => 'Ibb',
                'lat' => 13.9667,
                'lng' => 44.1667,
                'districts' => [
                    ['name_ar' => 'إب المدينة', 'name_en' => 'Ibb City', 'neighborhoods' => ['حي الثورة', 'حي الوحدة', 'حي المطار']],
                    ['name_ar' => 'جبلة', 'name_en' => 'Jiblah', 'neighborhoods' => ['حي المركز', 'حي القلعة']],
                    ['name_ar' => 'يريم', 'name_en' => 'Yarim', 'neighborhoods' => ['حي المركز', 'حي السوق']],
                ],
            ],
            'الحديدة' => [
                'en' => 'Al-Hudaydah',
                'lat' => 14.7979,
                'lng' => 42.9540,
                'districts' => [
                    ['name_ar' => 'الحديدة المدينة', 'name_en' => 'Al-Hudaydah City', 'neighborhoods' => ['حي الميناء', 'حي الثورة', 'حي السبعين']],
                    ['name_ar' => 'بيت الفقيه', 'name_en' => 'Bayt Al-Faqih', 'neighborhoods' => ['حي المركز', 'حي السوق']],
                    ['name_ar' => 'زبيد', 'name_en' => 'Zabid', 'neighborhoods' => ['حي المركز', 'حي القلعة']],
                ],
            ],
            'ذمار' => [
                'en' => 'Dhamar',
                'lat' => 14.5427,
                'lng' => 44.4050,
                'districts' => [
                    ['name_ar' => 'ذمار المدينة', 'name_en' => 'Dhamar City', 'neighborhoods' => ['حي الجامعة', 'حي الثورة', 'حي السلام']],
                    ['name_ar' => 'عنس', 'name_en' => 'Ans', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'المهرة' => [
                'en' => 'Al-Mahrah',
                'lat' => 16.5200,
                'lng' => 52.1770,
                'districts' => [
                    ['name_ar' => 'الغيضة', 'name_en' => 'Al-Ghaydah', 'neighborhoods' => ['حي المركز', 'حي الميناء', 'حي السلام']],
                    ['name_ar' => 'قشن', 'name_en' => 'Qishn', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'سيحوت', 'name_en' => 'Sayhut', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'مأرب' => [
                'en' => 'Marib',
                'lat' => 15.4542,
                'lng' => 45.3269,
                'districts' => [
                    ['name_ar' => 'مأرب المدينة', 'name_en' => 'Marib City', 'neighborhoods' => ['حي الروضة', 'حي الجامعة', 'حي النصر']],
                    ['name_ar' => 'صرواح', 'name_en' => 'Sirwah', 'neighborhoods' => ['حي المركز']],
                    ['name_ar' => 'مأرب الوادي', 'name_en' => 'Marib Al-Wadi', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'لحج' => [
                'en' => 'Lahij',
                'lat' => 13.0579,
                'lng' => 44.8831,
                'districts' => [
                    ['name_ar' => 'الحوطة', 'name_en' => 'Al-Hawtah', 'neighborhoods' => ['حي المركز', 'حي الوحدة', 'حي السلام']],
                    ['name_ar' => 'تبن', 'name_en' => 'Tuban', 'neighborhoods' => ['حي المركز', 'حي المنطقة الحرة']],
                ],
            ],
            'أبين' => [
                'en' => 'Abyan',
                'lat' => 13.5833,
                'lng' => 45.3667,
                'districts' => [
                    ['name_ar' => 'زنجبار', 'name_en' => 'Zinjibar', 'neighborhoods' => ['حي المركز', 'حي الوحدة']],
                    ['name_ar' => 'خنفر', 'name_en' => 'Khanfar', 'neighborhoods' => ['حي المركز', 'حي جعار']],
                ],
            ],
            'الضالع' => [
                'en' => 'Al-Dhale',
                'lat' => 13.6947,
                'lng' => 44.7300,
                'districts' => [
                    ['name_ar' => 'الضالع المدينة', 'name_en' => 'Al-Dhale City', 'neighborhoods' => ['حي المركز', 'حي الثورة']],
                    ['name_ar' => 'قعطبة', 'name_en' => 'Qaatabah', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'البيضاء' => [
                'en' => 'Al-Bayda',
                'lat' => 13.9833,
                'lng' => 45.5667,
                'districts' => [
                    ['name_ar' => 'البيضاء المدينة', 'name_en' => 'Al-Bayda City', 'neighborhoods' => ['حي المركز', 'حي الوحدة']],
                    ['name_ar' => 'رداع', 'name_en' => 'Radaa', 'neighborhoods' => ['حي المركز', 'حي القلعة']],
                ],
            ],
            'عمران' => [
                'en' => 'Amran',
                'lat' => 15.6594,
                'lng' => 43.9439,
                'districts' => [
                    ['name_ar' => 'عمران المدينة', 'name_en' => 'Amran City', 'neighborhoods' => ['حي المركز', 'حي الثورة']],
                    ['name_ar' => 'حجة', 'name_en' => 'Hajjah', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'صعدة' => [
                'en' => 'Saada',
                'lat' => 16.9400,
                'lng' => 43.7600,
                'districts' => [
                    ['name_ar' => 'صعدة المدينة', 'name_en' => 'Saada City', 'neighborhoods' => ['حي المركز', 'حي الوحدة']],
                ],
            ],
            'الجوف' => [
                'en' => 'Al-Jawf',
                'lat' => 16.0500,
                'lng' => 45.2833,
                'districts' => [
                    ['name_ar' => 'الحزم', 'name_en' => 'Al-Hazm', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'حجة' => [
                'en' => 'Hajjah',
                'lat' => 15.6917,
                'lng' => 43.6028,
                'districts' => [
                    ['name_ar' => 'حجة المدينة', 'name_en' => 'Hajjah City', 'neighborhoods' => ['حي المركز', 'حي الثورة']],
                    ['name_ar' => 'حرض', 'name_en' => 'Haradh', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'المحويت' => [
                'en' => 'Al-Mahwit',
                'lat' => 15.4700,
                'lng' => 43.5450,
                'districts' => [
                    ['name_ar' => 'المحويت المدينة', 'name_en' => 'Al-Mahwit City', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'ريمة' => [
                'en' => 'Raymah',
                'lat' => 14.6500,
                'lng' => 43.7167,
                'districts' => [
                    ['name_ar' => 'الجبين', 'name_en' => 'Al-Jabin', 'neighborhoods' => ['حي المركز']],
                ],
            ],
            'سقطرى' => [
                'en' => 'Socotra',
                'lat' => 12.4634,
                'lng' => 53.8237,
                'districts' => [
                    ['name_ar' => 'حديبو', 'name_en' => 'Hadibo', 'neighborhoods' => ['حي المركز', 'حي الساحل']],
                ],
            ],
        ];

        foreach ($yemenData as $govNameAr => $govData) {
            $governorate = Governorate::create([
                'name_ar' => $govNameAr,
                'name_en' => $govData['en'],
            ]);

            $governorates[] = $governorate;
            $locations[$governorate->id] = ['governorate' => $governorate, 'districts' => []];

            foreach ($govData['districts'] as $districtData) {
                $district = District::create([
                    'name_ar' => $districtData['name_ar'],
                    'name_en' => $districtData['name_en'],
                    'governorate_id' => $governorate->id,
                ]);

                $locations[$governorate->id]['districts'][] = $district;

                foreach ($districtData['neighborhoods'] as $neighborhoodName) {
                    Neighborhood::create([
                        'name_ar' => $neighborhoodName,
                        'name_en' => Str::slug($neighborhoodName),
                        'district_id' => $district->id,
                    ]);
                }
            }
        }

        $locations['governorates'] = $governorates;
        return $locations;
    }

    /**
     * إنشاء الباقات (بالدينار العراقي)
     */
    private function createPlans(): array
    {
        $plans = [];

        $plans[] = Plan::create([
            'name' => 'الباقة الأساسية',
            'slug' => 'basic',
            'description' => 'باقة مناسبة للمكاتب العقارية الصغيرة والمبتدئة',
            'price_monthly' => 50000,
            'price_quarterly' => 135000,
            'price_semi_annual' => 250000,
            'price_annual' => 480000,
            'max_properties' => 30,
            'max_employees' => 2,
            'trial_days' => 7,
            'features' => [
                'عرض 30 عقار',
                'موظفين اثنين',
                'دعم فني أساسي',
                'تقارير شهرية',
            ],
            'priority_level' => 1,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $plans[] = Plan::create([
            'name' => 'الباقة الفضية',
            'slug' => 'silver',
            'description' => 'باقة مناسبة للمكاتب العقارية المتوسطة',
            'price_monthly' => 100000,
            'price_quarterly' => 270000,
            'price_semi_annual' => 500000,
            'price_annual' => 960000,
            'max_properties' => 100,
            'max_employees' => 5,
            'trial_days' => 14,
            'features' => [
                'عرض 100 عقار',
                '5 موظفين',
                'دعم فني متقدم',
                'تقارير أسبوعية',
                'أولوية في نتائج البحث',
            ],
            'priority_level' => 3,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $plans[] = Plan::create([
            'name' => 'الباقة الذهبية',
            'slug' => 'gold',
            'description' => 'باقة مناسبة للمكاتب العقارية الكبيرة',
            'price_monthly' => 200000,
            'price_quarterly' => 540000,
            'price_semi_annual' => 1000000,
            'price_annual' => 1920000,
            'max_properties' => 300,
            'max_employees' => 10,
            'trial_days' => 14,
            'features' => [
                'عرض 300 عقار',
                '10 موظفين',
                'دعم فني VIP',
                'تقارير يومية',
                'أولوية عالية في البحث',
                'إعلان مجاني شهرياً',
            ],
            'priority_level' => 7,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $plans[] = Plan::create([
            'name' => 'الباقة الماسية',
            'slug' => 'diamond',
            'description' => 'باقة مميزة للشركات العقارية الكبرى',
            'price_monthly' => 400000,
            'price_quarterly' => 1080000,
            'price_semi_annual' => 2000000,
            'price_annual' => 3840000,
            'max_properties' => 0,
            'max_employees' => 25,
            'trial_days' => 30,
            'features' => [
                'عقارات غير محدودة',
                '25 موظف',
                'مدير حساب مخصص',
                'تقارير مخصصة',
                'أولوية قصوى في البحث',
                'صفحة مخصصة للمكتب',
                'إعلانات مجانية',
            ],
            'priority_level' => 10,
            'is_active' => true,
            'is_visible' => true,
        ]);

        $plans[] = Plan::create([
            'name' => 'باقة VIP',
            'slug' => 'vip',
            'description' => 'باقة خاصة للعملاء المميزين - بالاتفاق',
            'price_monthly' => 750000,
            'price_quarterly' => 2025000,
            'price_semi_annual' => 3750000,
            'price_annual' => 7200000,
            'max_properties' => 0,
            'max_employees' => 0,
            'trial_days' => 60,
            'features' => [
                'كل مميزات الباقة الماسية',
                'موظفين غير محدود',
                'مدير حساب مخصص',
                'تسويق مجاني',
                'أولوية مطلقة',
                'دعم 24/7',
            ],
            'priority_level' => 15,
            'is_active' => true,
            'is_visible' => false,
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
            ['name' => 'منزل', 'icon' => '🏠', 'order' => 2],
            ['name' => 'فيلا', 'icon' => '🏡', 'order' => 3],
            ['name' => 'أرض سكنية', 'icon' => '🏞️', 'order' => 4],
            ['name' => 'أرض تجارية', 'icon' => '📐', 'order' => 5],
            ['name' => 'أرض زراعية', 'icon' => '🌾', 'order' => 6],
            ['name' => 'محل تجاري', 'icon' => '🏪', 'order' => 7],
            ['name' => 'مكتب', 'icon' => '🏢', 'order' => 8],
            ['name' => 'مخزن', 'icon' => '🏭', 'order' => 9],
            ['name' => 'عمارة', 'icon' => '🏗️', 'order' => 10],
            ['name' => 'بيت ريفي', 'icon' => '🏘️', 'order' => 11],
            ['name' => 'شاليه', 'icon' => '🏖️', 'order' => 12],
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
            OfferType::create(['name' => 'للاستثمار']),
        ];
    }

    /**
     * إنشاء المكاتب العقارية العراقية
     */
    private function createOffices(array $locations, array $plans): array
    {
        $offices = [];
        $governorates = $locations['governorates'];

        $officeData = [
            ['name' => 'مكتب دار السلام العقاري', 'owner' => 'أحمد محمد العبيدي'],
            ['name' => 'مكتب الرافدين للعقارات', 'owner' => 'علي حسين الجبوري'],
            ['name' => 'شركة بابل العقارية', 'owner' => 'محمد عبدالله الربيعي'],
            ['name' => 'مكتب النخيل للعقارات', 'owner' => 'حسن كاظم الموسوي'],
            ['name' => 'مكتب الفرات العقاري', 'owner' => 'عمر فاضل الدليمي'],
            ['name' => 'مكتب دجلة للعقارات', 'owner' => 'كريم جاسم العامري'],
            ['name' => 'شركة أور العقارية', 'owner' => 'سعد عبدالرحمن الشمري'],
            ['name' => 'مكتب الأصالة العقاري', 'owner' => 'ياسر خالد التميمي'],
            ['name' => 'مكتب المستقبل للعقارات', 'owner' => 'فاضل عباس الكناني'],
            ['name' => 'مكتب الثقة العقاري', 'owner' => 'مصطفى حميد السعدي'],
            ['name' => 'شركة الوفاء العقارية', 'owner' => 'حيدر علي الحسيني'],
            ['name' => 'مكتب الإعمار للعقارات', 'owner' => 'نبيل صالح الزبيدي'],
            ['name' => 'مكتب الريادة العقاري', 'owner' => 'طارق عبدالكريم المالكي'],
            ['name' => 'مكتب الأمانة للعقارات', 'owner' => 'جعفر محسن الخفاجي'],
            ['name' => 'شركة العراق الحديث العقارية', 'owner' => 'باسم نوري العزاوي'],
        ];

        foreach ($officeData as $index => $data) {
            $governorate = $governorates[$index % count($governorates)];
            $districtsList = $locations[$governorate->id]['districts'];
            $district = $districtsList[$index % count($districtsList)];
            $slug = Str::slug($data['name']);

            $offices[] = Office::create([
                'name' => $data['name'],
                'owner_name' => $data['owner'],
                'slug' => $slug,
                'email' => $slug . '@dalilaqar.iq',
                'phone' => '+9647' . rand(700, 899) . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                'mobile_phone' => '+9647' . rand(500, 699) . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                'whatsapp_number' => '+9647' . rand(700, 899) . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                'commercial_license' => 'IQ-' . date('Y') . '-' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'description' => "مكتب {$data['name']} - نقدم أفضل الخدمات العقارية في {$governorate->name_ar}. خبرة تمتد لأكثر من " . rand(5, 20) . " سنوات في مجال العقارات.",
                'governorate_id' => $governorate->id,
                'district_id' => $district->id,
                'address' => "شارع " . ['الجمهورية', 'فلسطين', 'الكفاح', 'السعدون', 'الرشيد', 'المتنبي'][rand(0, 5)] . "، {$district->name_ar}، {$governorate->name_ar}",
                'latitude' => 33.3 + (rand(-300, 300) / 100),
                'longitude' => 44.3 + (rand(-300, 300) / 100),
                'is_verified' => $index < 12,
                'verification_date' => $index < 12 ? now()->subDays(rand(10, 90)) : null,
                'rating' => round(3.5 + (rand(0, 15) / 10), 2),
                'total_ratings' => rand(15, 200),
                'total_properties' => 0,
                'total_views' => rand(500, 5000),
                'status' => $index < 13 ? 'active' : 'inactive',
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
            if ($office->status !== 'active') continue;

            $planIndex = $index % count($plans);
            $plan = $plans[$planIndex];

            $billingPeriods = ['monthly', 'quarterly', 'semi_annual', 'annual'];
            $billingPeriod = $billingPeriods[$index % count($billingPeriods)];

            $startDate = now()->subDays(rand(10, 90));
            $endDate = match($billingPeriod) {
                'monthly' => $startDate->copy()->addMonth(),
                'quarterly' => $startDate->copy()->addMonths(3),
                'semi_annual' => $startDate->copy()->addMonths(6),
                'annual' => $startDate->copy()->addYear(),
            };

            $status = $index < 11 ? 'active' : 'pending';

            $subscription = Subscription::create([
                'office_id' => $office->id,
                'plan_id' => $plan->id,
                'billing_period' => $billingPeriod,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'trial_ends_at' => $plan->trial_days > 0 ? $startDate->copy()->addDays($plan->trial_days) : null,
                'status' => $status,
                'notes' => "اشتراك {$office->name} في {$plan->name}",
            ]);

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
            $status = $subscription->status === 'active' ? 'confirmed' : 'pending';

            Payment::create([
                'office_id' => $subscription->office_id,
                'subscription_id' => $subscription->id,
                'plan_id' => $subscription->plan_id,
                'billing_period' => $subscription->billing_period,
                'amount' => $amount,
                'payment_method' => ['bank_transfer', 'cash', 'bank_transfer', 'cash'][rand(0, 3)],
                'payment_date' => $subscription->start_date,
                'payment_status' => $status,
                'confirmed_by' => ($status === 'confirmed' && $adminUser) ? $adminUser->id : null,
                'confirmed_at' => $status === 'confirmed' ? $subscription->start_date : null,
            ]);
        }

        // إضافة مدفوعات إضافية (تجديدات سابقة)
        $activeOffices = Office::where('status', 'active')->take(8)->get();
        foreach ($activeOffices as $office) {
            $sub = $office->subscriptions()->first();
            if (!$sub) continue;

            for ($i = 0; $i < rand(1, 3); $i++) {
                Payment::create([
                    'office_id' => $office->id,
                    'subscription_id' => $sub->id,
                    'plan_id' => $sub->plan_id,
                    'billing_period' => $sub->billing_period,
                    'amount' => $sub->plan->getPriceForPeriod($sub->billing_period),
                    'payment_method' => ['bank_transfer', 'cash'][rand(0, 1)],
                    'payment_date' => now()->subMonths(rand(2, 8)),
                    'payment_status' => 'confirmed',
                    'confirmed_by' => $adminUser?->id,
                    'confirmed_at' => now()->subMonths(rand(2, 8)),
                ]);
            }
        }
    }

    /**
     * إنشاء العقارات (50+ عقار)
     */
    private function createProperties(array $offices, array $locations, array $propertyTypes, array $offerTypes): void
    {
        $governorates = $locations['governorates'];

        $descriptions = [
            'شقة' => [
                'شقة حديثة البناء بتشطيبات فاخرة، تتكون من غرفتين نوم وصالة واسعة ومطبخ مجهز بالكامل',
                'شقة مفروشة بالكامل في موقع مميز قريب من الخدمات والأسواق',
                'شقة طابق أرضي مع حديقة خاصة، مناسبة للعائلات',
                'شقة بإطلالة رائعة، طابق عالي، مصعد وموقف سيارة',
            ],
            'منزل' => [
                'منزل مستقل بمساحة واسعة، يتكون من طابقين مع حديقة أمامية وخلفية',
                'منزل حديث البناء بتصميم عصري، 4 غرف نوم مع ملحق خارجي',
                'منزل ركن على شارعين، مساحة 200 متر مربع، قريب من المدارس',
            ],
            'فيلا' => [
                'فيلا فاخرة بتصميم حديث، مسبح خاص وحديقة واسعة، 5 غرف نوم',
                'فيلا مستقلة في مجمع سكني راقي، أمن وحراسة 24 ساعة',
                'فيلا دوبلكس بمساحة 400 متر مربع، تشطيبات سوبر ديلوكس',
            ],
            'أرض سكنية' => [
                'أرض سكنية بموقع مميز، مساحة 200 متر مربع، جاهزة للبناء',
                'قطعة أرض سكنية في منطقة هادئة، قريبة من الشارع الرئيسي',
            ],
            'محل تجاري' => [
                'محل تجاري على شارع رئيسي، مساحة 50 متر مربع، مناسب لجميع الأنشطة',
                'محل تجاري بواجهة زجاجية، موقع حيوي في سوق تجاري',
            ],
            'مكتب' => [
                'مكتب إداري مجهز بالكامل في برج تجاري حديث',
                'مكتب بمساحة 80 متر مربع، طابق ثالث مع مصعد',
            ],
            'مخزن' => [
                'مخزن بمساحة كبيرة مناسب للتخزين التجاري، باب كبير للشاحنات',
                'مخزن صناعي بمساحة 500 متر مربع في منطقة صناعية',
            ],
            'عمارة' => [
                'عمارة سكنية مكونة من 4 طوابق، 8 شقق، دخل شهري ممتاز',
                'عمارة تجارية سكنية في موقع حيوي، مؤجرة بالكامل',
            ],
        ];

        $propertyCount = 0;

        foreach ($offices as $office) {
            if ($office->status !== 'active' || !$office->hasActiveSubscription()) {
                continue;
            }

            $maxProperties = $office->max_properties == 0 ? 15 : min($office->max_properties, 12);
            $propertiesCount = rand(4, $maxProperties);

            for ($i = 0; $i < $propertiesCount; $i++) {
                $governorate = $governorates[rand(0, count($governorates) - 1)];
                $districtsList = $locations[$governorate->id]['districts'];
                $district = $districtsList[rand(0, count($districtsList) - 1)];
                $neighborhood = Neighborhood::where('district_id', $district->id)->inRandomOrder()->first();

                $propertyType = $propertyTypes[rand(0, count($propertyTypes) - 1)];
                $offerType = $offerTypes[rand(0, count($offerTypes) - 1)];

                // أسعار واقعية بالدينار العراقي
                $price = match(true) {
                    str_contains($propertyType->name, 'شقة') => rand(75, 250) * 1000000,
                    str_contains($propertyType->name, 'منزل') => rand(100, 400) * 1000000,
                    str_contains($propertyType->name, 'فيلا') => rand(250, 800) * 1000000,
                    str_contains($propertyType->name, 'أرض') => rand(50, 300) * 1000000,
                    str_contains($propertyType->name, 'محل') => rand(80, 200) * 1000000,
                    str_contains($propertyType->name, 'مكتب') => rand(60, 150) * 1000000,
                    str_contains($propertyType->name, 'مخزن') => rand(40, 120) * 1000000,
                    str_contains($propertyType->name, 'عمارة') => rand(500, 2000) * 1000000,
                    default => rand(50, 300) * 1000000,
                };

                // إذا كان إيجار، السعر أقل بكثير
                if (str_contains($offerType->name, 'إيجار')) {
                    $price = match(true) {
                        str_contains($propertyType->name, 'شقة') => rand(300, 800) * 1000,
                        str_contains($propertyType->name, 'منزل') => rand(500, 1500) * 1000,
                        str_contains($propertyType->name, 'فيلا') => rand(1000, 3000) * 1000,
                        str_contains($propertyType->name, 'محل') => rand(400, 1200) * 1000,
                        str_contains($propertyType->name, 'مكتب') => rand(300, 900) * 1000,
                        str_contains($propertyType->name, 'مخزن') => rand(200, 600) * 1000,
                        default => rand(300, 1000) * 1000,
                    };
                }

                $descKey = $propertyType->name;
                $descOptions = $descriptions[$descKey] ?? ["عقار مميز {$offerType->name} في حي {$neighborhood->name_ar}"];
                $description = $descOptions[rand(0, count($descOptions) - 1)];

                $property = Property::create([
                    'office_id' => $office->id,
                    'property_type_id' => $propertyType->id,
                    'offer_type_id' => $offerType->id,
                    'title' => "{$propertyType->name} {$offerType->name} في {$neighborhood->name_ar} - {$governorate->name_ar}",
                    'description' => $description . ". الموقع: {$neighborhood->name_ar}، {$district->name_ar}، {$governorate->name_ar}",
                    'price' => $price,
                    'price_negotiable' => rand(0, 1),
                    'governorate_id' => $governorate->id,
                    'district_id' => $district->id,
                    'neighborhood_id' => $neighborhood->id,
                    'address' => "شارع " . ['الرئيسي', 'الفرعي', 'التجاري', 'السكني'][rand(0, 3)] . "، {$neighborhood->name_ar}",
                    'latitude' => 33.3 + (rand(-300, 300) / 100),
                    'longitude' => 44.3 + (rand(-300, 300) / 100),
                    'status' => ['available', 'available', 'available', 'reserved', 'sold'][rand(0, 4)],
                    'views_count' => rand(20, 1500),
                    'published_at' => now()->subDays(rand(1, 60)),
                ]);

                // إنشاء صور للعقار
                $imagesCount = rand(3, 6);
                for ($j = 0; $j < $imagesCount; $j++) {
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'image_path' => "properties/property-{$property->id}-image-{$j}.jpg",
                        'is_primary' => $j === 0,
                        'order' => $j,
                    ]);
                }

                $propertyCount++;
            }

            $office->update([
                'total_properties' => $office->properties()->count(),
            ]);
        }

        $this->command->info("   تم إنشاء {$propertyCount} عقار");
    }

    /**
     * إنشاء مستخدمي المكاتب (مالك + موظفين)
     */
    private function createOfficeUsers(array $offices): void
    {
        $totalUsers = 0;

        foreach ($offices as $office) {
            if ($office->status !== 'active') {
                continue;
            }

            $slug = $office->slug;

            // إنشاء مالك المكتب
            User::create([
                'name' => $office->owner_name,
                'email' => "owner-{$slug}@dalilaqar.iq",
                'password' => bcrypt('password'),
                'user_type' => 'office_owner',
                'role' => 'owner',
                'office_id' => $office->id,
                'is_active' => true,
                'phone_number' => $office->phone,
            ]);
            $totalUsers++;

            // إنشاء 1-2 موظفين لبعض المكاتب (أول 10 مكاتب)
            if ($office->id <= 10) {
                // موظف أول (مدير)
                User::create([
                    'name' => 'مدير - ' . $office->name,
                    'email' => "employee1-{$slug}@dalilaqar.iq",
                    'password' => bcrypt('password'),
                    'user_type' => 'office_employee',
                    'role' => 'manager',
                    'office_id' => $office->id,
                    'is_active' => true,
                ]);
                $totalUsers++;

                // موظف ثاني (موظف عادي) لأول 5 مكاتب فقط
                if ($office->id <= 5) {
                    User::create([
                        'name' => 'موظف - ' . $office->name,
                        'email' => "employee2-{$slug}@dalilaqar.iq",
                        'password' => bcrypt('password'),
                        'user_type' => 'office_employee',
                        'role' => 'employee',
                        'office_id' => $office->id,
                        'is_active' => true,
                    ]);
                    $totalUsers++;
                }
            }
        }

        $this->command->info("   تم إنشاء {$totalUsers} مستخدم للمكاتب");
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
        $this->command->info('📍 الأحياء: ' . Neighborhood::count());
        $this->command->info('📦 الباقات: ' . Plan::count());
        $this->command->info('🏢 المكاتب: ' . Office::count());
        $this->command->info('� مستخدمي المكاتب: ' . User::whereIn('user_type', ['office_owner', 'office_employee'])->count());
        $this->command->info('�📝 الاشتراكات: ' . Subscription::count());
        $this->command->info('💰 المدفوعات: ' . Payment::count());
        $this->command->info('🏠 أنواع العقارات: ' . PropertyType::count());
        $this->command->info('💼 أنواع العروض: ' . OfferType::count());
        $this->command->info('🏘️ العقارات: ' . Property::count());
        $this->command->info('🖼️ صور العقارات: ' . PropertyImage::count());
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');

        // طباعة بيانات أول مالك مكتب
        $firstOwner = User::where('user_type', 'office_owner')->first();
        if ($firstOwner) {
            $this->command->info('');
            $this->command->info('🔐 بيانات دخول أول مالك مكتب:');
            $this->command->info("   Email: {$firstOwner->email}");
            $this->command->info('   Password: password');
        }

        $this->command->info('');
    }
}
