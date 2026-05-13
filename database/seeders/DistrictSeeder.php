<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\Governorate;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        // مديريات صنعاء (أمانة العاصمة)
        $sanaa = Governorate::where('name_ar', 'صنعاء (أمانة العاصمة)')->first();
        if ($sanaa) {
            $districts = [
                ['name_ar' => 'الوحدة', 'name_en' => 'Al Wahdah', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'التحرير', 'name_en' => 'At Tahrir', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'الصافية', 'name_en' => 'As Safi\'ah', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'شعوب', 'name_en' => 'Shu\'ub', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'معين', 'name_en' => 'Ma\'in', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'الثورة', 'name_en' => 'Ath Thawrah', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'صنعاء القديمة', 'name_en' => 'Old Sana\'a', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'بني الحارث', 'name_en' => 'Bani Al Harith', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'همدان', 'name_en' => 'Hamdan', 'governorate_id' => $sanaa->id],
                ['name_ar' => 'أزال', 'name_en' => 'Azal', 'governorate_id' => $sanaa->id],
            ];
            
            foreach ($districts as $district) {
                District::create($district);
            }
        }

        // مديريات عدن
        $aden = Governorate::where('name_ar', 'عدن')->first();
        if ($aden) {
            $districts = [
                ['name_ar' => 'كريتر', 'name_en' => 'Crater', 'governorate_id' => $aden->id],
                ['name_ar' => 'المعلا', 'name_en' => 'Al Mualla', 'governorate_id' => $aden->id],
                ['name_ar' => 'خور مكسر', 'name_en' => 'Khormaksar', 'governorate_id' => $aden->id],
                ['name_ar' => 'الشيخ عثمان', 'name_en' => 'Sheikh Othman', 'governorate_id' => $aden->id],
                ['name_ar' => 'المنصورة', 'name_en' => 'Al Mansura', 'governorate_id' => $aden->id],
                ['name_ar' => 'دار سعد', 'name_en' => 'Dar Saad', 'governorate_id' => $aden->id],
                ['name_ar' => 'البريقة', 'name_en' => 'Al Buraiqeh', 'governorate_id' => $aden->id],
                ['name_ar' => 'التواهي', 'name_en' => 'At Tawahi', 'governorate_id' => $aden->id],
            ];
            
            foreach ($districts as $district) {
                District::create($district);
            }
        }

        // مديريات تعز
        $taiz = Governorate::where('name_ar', 'تعز')->first();
        if ($taiz) {
            $districts = [
                ['name_ar' => 'القاهرة', 'name_en' => 'Al Qahirah', 'governorate_id' => $taiz->id],
                ['name_ar' => 'المظفر', 'name_en' => 'Al Mudhaffar', 'governorate_id' => $taiz->id],
                ['name_ar' => 'صالة', 'name_en' => 'Salh', 'governorate_id' => $taiz->id],
                ['name_ar' => 'الصلو', 'name_en' => 'As Silw', 'governorate_id' => $taiz->id],
                ['name_ar' => 'المخا', 'name_en' => 'Al Mokha', 'governorate_id' => $taiz->id],
            ];
            
            foreach ($districts as $district) {
                District::create($district);
            }
        }

        // مديريات الحديدة
        $hudaydah = Governorate::where('name_ar', 'الحديدة')->first();
        if ($hudaydah) {
            $districts = [
                ['name_ar' => 'الحديدة', 'name_en' => 'Al Hudaydah City', 'governorate_id' => $hudaydah->id],
                ['name_ar' => 'الحوك', 'name_en' => 'Al Hawk', 'governorate_id' => $hudaydah->id],
                ['name_ar' => 'باجل', 'name_en' => 'Bajil', 'governorate_id' => $hudaydah->id],
                ['name_ar' => 'زبيد', 'name_en' => 'Zabid', 'governorate_id' => $hudaydah->id],
            ];
            
            foreach ($districts as $district) {
                District::create($district);
            }
        }
    }
}
