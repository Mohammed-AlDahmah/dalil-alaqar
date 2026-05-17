<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promotion;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🎁 إنشاء العروض الخاصة...');

        $promotions = [
            [
                'title' => 'عرض الافتتاح - خصم 20%',
                'description' => 'خصم 20% على جميع الباقات بمناسبة الافتتاح',
                'type' => 'percentage',
                'discount_value' => 20,
                'start_date' => now(),
                'end_date' => now()->addMonths(1),
                'terms' => 'العرض ساري لمدة شهر واحد فقط',
                'max_usage' => 50,
                'usage_count' => 0,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'عرض الباقة السنوية',
                'description' => 'خصم 500 ريال عند الاشتراك بالباقة السنوية',
                'type' => 'fixed_amount',
                'discount_value' => 500,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'terms' => 'يطبق فقط على الاشتراك السنوي',
                'max_usage' => null,
                'usage_count' => 0,
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'ميزة الإعلان المميز مجاناً',
                'description' => 'احصل على إعلان مميز مجاني لمدة أسبوع',
                'type' => 'free_feature',
                'discount_value' => null,
                'start_date' => now()->addWeek(),
                'end_date' => now()->addMonths(2),
                'terms' => 'متاح لأول 20 مكتب فقط',
                'max_usage' => 20,
                'usage_count' => 0,
                'is_active' => true,
                'status' => 'scheduled',
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::updateOrCreate(
                ['title' => $promo['title']],
                $promo
            );
        }

        $this->command->info('✅ تم إنشاء ' . count($promotions) . ' عروض');
    }
}
