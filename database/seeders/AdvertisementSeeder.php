<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Advertisement;

class AdvertisementSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📢 إنشاء الإعلانات...');

        $ads = [
            [
                'title' => 'إعلان الصفحة الرئيسية',
                'description' => 'إعلان ترويجي في أعلى الصفحة الرئيسية',
                'image' => 'advertisements/sample-banner.jpg',
                'link' => 'https://example.com',
                'position' => 'home_top',
                'order' => 1,
                'start_date' => now(),
                'end_date' => now()->addMonths(3),
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'إعلان صفحة البحث',
                'description' => 'إعلان يظهر في صفحة البحث عن العقارات',
                'image' => 'advertisements/sample-search.jpg',
                'link' => 'https://example.com/search',
                'position' => 'search_page',
                'order' => 1,
                'start_date' => now(),
                'end_date' => now()->addMonths(2),
                'is_active' => true,
                'status' => 'active',
            ],
            [
                'title' => 'إعلان الشريط الجانبي',
                'description' => 'إعلان في الشريط الجانبي',
                'image' => 'advertisements/sample-sidebar.jpg',
                'position' => 'sidebar',
                'order' => 1,
                'start_date' => now(),
                'end_date' => now()->addMonth(),
                'is_active' => true,
                'status' => 'active',
            ],
        ];

        foreach ($ads as $ad) {
            Advertisement::updateOrCreate(
                ['title' => $ad['title']],
                $ad
            );
        }

        $this->command->info('✅ تم إنشاء ' . count($ads) . ' إعلانات');
    }
}
