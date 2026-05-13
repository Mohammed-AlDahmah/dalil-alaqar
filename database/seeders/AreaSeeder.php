<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\District;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        // مناطق في مديرية الوحدة - صنعاء
        $wahdah = District::where('name_ar', 'الوحدة')->first();
        if ($wahdah) {
            $areas = [
                ['name_ar' => 'حي الزبيري', 'name_en' => 'Al Zubairi', 'district_id' => $wahdah->id],
                ['name_ar' => 'حي الجراف', 'name_en' => 'Al Jaraf', 'district_id' => $wahdah->id],
                ['name_ar' => 'حي الستين', 'name_en' => 'Al Sitteen', 'district_id' => $wahdah->id],
                ['name_ar' => 'حي الجامعة', 'name_en' => 'University District', 'district_id' => $wahdah->id],
            ];
            
            foreach ($areas as $area) {
                Area::create($area);
            }
        }

        // مناطق في مديرية التحرير - صنعاء
        $tahrir = District::where('name_ar', 'التحرير')->first();
        if ($tahrir) {
            $areas = [
                ['name_ar' => 'حي الحصبة', 'name_en' => 'Al Hasbah', 'district_id' => $tahrir->id],
                ['name_ar' => 'حي القاع', 'name_en' => 'Al Qa\'', 'district_id' => $tahrir->id],
                ['name_ar' => 'حي الروضة', 'name_en' => 'Ar Rawdah', 'district_id' => $tahrir->id],
            ];
            
            foreach ($areas as $area) {
                Area::create($area);
            }
        }

        // مناطق في مديرية كريتر - عدن
        $crater = District::where('name_ar', 'كريتر')->first();
        if ($crater) {
            $areas = [
                ['name_ar' => 'حي المدينة', 'name_en' => 'Al Madinah', 'district_id' => $crater->id],
                ['name_ar' => 'حي صيرة', 'name_en' => 'Sirah', 'district_id' => $crater->id],
                ['name_ar' => 'حي الطويلة', 'name_en' => 'At Tawilah', 'district_id' => $crater->id],
            ];
            
            foreach ($areas as $area) {
                Area::create($area);
            }
        }

        // مناطق في مديرية خور مكسر - عدن
        $khormaksar = District::where('name_ar', 'خور مكسر')->first();
        if ($khormaksar) {
            $areas = [
                ['name_ar' => 'حي المطار', 'name_en' => 'Airport District', 'district_id' => $khormaksar->id],
                ['name_ar' => 'حي الشهيد', 'name_en' => 'Ash Shaheed', 'district_id' => $khormaksar->id],
                ['name_ar' => 'حي الممدارة', 'name_en' => 'Al Mamdarah', 'district_id' => $khormaksar->id],
            ];
            
            foreach ($areas as $area) {
                Area::create($area);
            }
        }

        // مناطق في مديرية القاهرة - تعز
        $qahirah = District::where('name_ar', 'القاهرة')->first();
        if ($qahirah) {
            $areas = [
                ['name_ar' => 'حي الجمهورية', 'name_en' => 'Al Jumhuriyah', 'district_id' => $qahirah->id],
                ['name_ar' => 'حي الضبوة', 'name_en' => 'Ad Dabwah', 'district_id' => $qahirah->id],
            ];
            
            foreach ($areas as $area) {
                Area::create($area);
            }
        }
    }
}
