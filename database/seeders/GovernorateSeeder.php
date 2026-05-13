<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;

class GovernorateSeeder extends Seeder
{
    public function run(): void
    {
        $governorates = [
            ['name_ar' => 'صنعاء', 'name_en' => 'Sana\'a', 'is_active' => true],
            ['name_ar' => 'عدن', 'name_en' => 'Aden', 'is_active' => true],
            ['name_ar' => 'تعز', 'name_en' => 'Taiz', 'is_active' => true],
            ['name_ar' => 'الحديدة', 'name_en' => 'Al Hudaydah', 'is_active' => true],
            ['name_ar' => 'إب', 'name_en' => 'Ibb', 'is_active' => true],
            ['name_ar' => 'ذمار', 'name_en' => 'Dhamar', 'is_active' => true],
            ['name_ar' => 'حضرموت', 'name_en' => 'Hadramaut', 'is_active' => true],
            ['name_ar' => 'المحويت', 'name_en' => 'Al Mahwit', 'is_active' => true],
            ['name_ar' => 'حجة', 'name_en' => 'Hajjah', 'is_active' => true],
            ['name_ar' => 'صعدة', 'name_en' => 'Saada', 'is_active' => true],
            ['name_ar' => 'عمران', 'name_en' => 'Amran', 'is_active' => true],
            ['name_ar' => 'البيضاء', 'name_en' => 'Al Bayda', 'is_active' => true],
            ['name_ar' => 'مأرب', 'name_en' => 'Marib', 'is_active' => true],
            ['name_ar' => 'الجوف', 'name_en' => 'Al Jawf', 'is_active' => true],
            ['name_ar' => 'لحج', 'name_en' => 'Lahij', 'is_active' => true],
            ['name_ar' => 'أبين', 'name_en' => 'Abyan', 'is_active' => true],
            ['name_ar' => 'شبوة', 'name_en' => 'Shabwah', 'is_active' => true],
            ['name_ar' => 'المهرة', 'name_en' => 'Al Mahrah', 'is_active' => true],
            ['name_ar' => 'ريمة', 'name_en' => 'Raymah', 'is_active' => true],
            ['name_ar' => 'الضالع', 'name_en' => 'Ad Dali', 'is_active' => true],
            ['name_ar' => 'صنعاء (أمانة العاصمة)', 'name_en' => 'Sana\'a City', 'is_active' => true],
            ['name_ar' => 'سقطرى', 'name_en' => 'Socotra', 'is_active' => true],
        ];

        foreach ($governorates as $governorate) {
            Governorate::create($governorate);
        }
    }
}
