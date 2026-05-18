<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promotion;
use App\Models\Office;
use App\Models\Plan;
use App\Models\Property;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🎁 إنشاء العروض الترويجية...');

        $offices = Office::where('status', 'active')->take(5)->get();
        $plans = Plan::all();
        $properties = Property::take(5)->get();

        $promotions = [
            [
                'title' => 'عرض الافتتاح - خصم 25% على الباقة السنوية',
                'description' => 'بمناسبة إطلاق منصة دليل العقار، خصم 25% على جميع الباقات السنوية',
                'type' => 'percentage',
                'discount_value' => 25,
                'office_id' => null,
                'plan_id' => $plans->first()?->id,
                'start_date' => now(),
                'end_date' => now()->addMonths(2),
                'terms' => 'العرض ساري لمدة شهرين فقط. يطبق على الاشتراك السنوي الجديد فقط.',
                'max_usage' => 100,
                'usage_count' => 23,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'خصم 50,000 د.ع على الباقة الذهبية',
                'description' => 'خصم ثابت 50,000 دينار عراقي عند الاشتراك بالباقة الذهبية',
                'type' => 'fixed_amount',
                'discount_value' => 50000,
                'office_id' => null,
                'plan_id' => $plans->where('slug', 'gold')->first()?->id,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'terms' => 'يطبق على الاشتراك الجديد فقط. لا يجمع مع عروض أخرى.',
                'max_usage' => 50,
                'usage_count' => 8,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'شهر إضافي مجاني مع الباقة الماسية',
                'description' => 'اشترك بالباقة الماسية واحصل على شهر إضافي مجاناً',
                'type' => 'free_feature',
                'discount_value' => null,
                'office_id' => null,
                'plan_id' => $plans->where('slug', 'diamond')->first()?->id,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addMonths(4),
                'terms' => 'يضاف الشهر المجاني تلقائياً عند تفعيل الاشتراك',
                'max_usage' => 30,
                'usage_count' => 5,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'عرض رمضان - خصم 30%',
                'description' => 'خصم 30% على جميع الباقات بمناسبة شهر رمضان المبارك',
                'type' => 'percentage',
                'discount_value' => 30,
                'office_id' => null,
                'plan_id' => null,
                'start_date' => now()->addMonth(),
                'end_date' => now()->addMonths(2),
                'terms' => 'العرض ساري خلال شهر رمضان فقط',
                'max_usage' => 200,
                'usage_count' => 0,
                'is_active' => true,
                'status' => 'scheduled',
            ],
            [
                'title' => 'عرض خاص - مكتب دار السلام',
                'description' => 'عرض خاص من مكتب دار السلام: خصم 10% على جميع العقارات المعروضة',
                'type' => 'percentage',
                'discount_value' => 10,
                'office_id' => $offices->get(0)?->id,
                'property_id' => null,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addMonths(1),
                'terms' => 'الخصم على سعر العقار المعلن. قابل للتفاوض.',
                'max_usage' => null,
                'usage_count' => 12,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'إعلان مميز مجاني لمدة أسبوع',
                'description' => 'احصل على إعلان مميز مجاني لعقارك لمدة أسبوع كامل',
                'type' => 'free_feature',
                'discount_value' => null,
                'office_id' => null,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'terms' => 'متاح لأول 50 مكتب يسجل هذا الشهر',
                'max_usage' => 50,
                'usage_count' => 18,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'خصم 20% للمكاتب الجديدة',
                'description' => 'خصم ترحيبي 20% للمكاتب المسجلة حديثاً على أول اشتراك',
                'type' => 'percentage',
                'discount_value' => 20,
                'office_id' => null,
                'start_date' => now()->subDays(30),
                'end_date' => now()->addMonths(6),
                'terms' => 'يطبق على أول اشتراك فقط. المكتب يجب أن يكون مسجل خلال آخر 30 يوم.',
                'max_usage' => null,
                'usage_count' => 35,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'عرض الصيف - ترقية مجانية',
                'description' => 'ترقية مجانية من الباقة الفضية إلى الذهبية لمدة شهر',
                'type' => 'free_feature',
                'discount_value' => null,
                'office_id' => null,
                'plan_id' => $plans->where('slug', 'silver')->first()?->id,
                'start_date' => now()->subMonths(2),
                'end_date' => now()->subDays(15),
                'terms' => 'انتهى العرض',
                'max_usage' => 40,
                'usage_count' => 40,
                'is_active' => false,
                'status' => 'expired',
            ],
            [
                'title' => 'خصم 100,000 د.ع على عقار مميز',
                'description' => 'خصم خاص على عقار مميز في منطقة المنصور - بغداد',
                'type' => 'fixed_amount',
                'discount_value' => 100000,
                'office_id' => $offices->get(1)?->id,
                'property_id' => $properties->get(0)?->id,
                'start_date' => now(),
                'end_date' => now()->addDays(15),
                'terms' => 'العرض على هذا العقار فقط. الأولوية لأول متصل.',
                'max_usage' => 1,
                'usage_count' => 0,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'عرض متوقف مؤقتاً',
                'description' => 'عرض تم إيقافه مؤقتاً لمراجعة الشروط',
                'type' => 'percentage',
                'discount_value' => 15,
                'office_id' => $offices->get(3)?->id,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addMonths(2),
                'terms' => 'متوقف مؤقتاً',
                'max_usage' => 25,
                'usage_count' => 3,
                'is_active' => false,
                'status' => 'paused',
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['title' => $promo['title']],
                $promo
            );
        }

        $this->command->info('✅ تم إنشاء ' . count($promotions) . ' عرض ترويجي');
    }
}
