<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Office;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('⭐ إنشاء التقييمات...');

        $offices = Office::where('status', 'active')->get();

        $reviewerNames = [
            'أحمد العلي', 'محمد الحسيني', 'علي الموسوي', 'حسين الجبوري',
            'عمر الدليمي', 'كريم الشمري', 'سعد التميمي', 'فاضل العامري',
            'مصطفى الربيعي', 'حيدر الكناني', 'نبيل الزبيدي', 'طارق المالكي',
            'جعفر الخفاجي', 'باسم العزاوي', 'ياسر السعدي', 'رائد الحمداني',
            'زيد الكبيسي', 'عادل النعيمي', 'سامر البياتي', 'وليد الجنابي',
            'أم محمد', 'فاطمة الحسيني', 'زينب العلوي', 'نور الهاشمي',
            'سارة الكاظمي', 'هدى الموسوي', 'مريم الصدر', 'رقية العبادي',
        ];

        $positiveComments = [
            'مكتب ممتاز وتعامل راقي جداً. أنصح الجميع بالتعامل معهم.',
            'خدمة سريعة واحترافية. وجدت العقار المناسب خلال أسبوع واحد.',
            'أسعار معقولة وصدق في التعامل. شكراً لكم.',
            'فريق عمل محترف ومتعاون. ساعدوني كثيراً في إيجاد شقة مناسبة.',
            'تجربة ممتازة من البداية للنهاية. المكتب يستحق التقييم العالي.',
            'أفضل مكتب عقاري تعاملت معه. الأمانة والمصداقية عنوانهم.',
            'سرعة في الإنجاز ودقة في المواعيد. أنصح بهم بشدة.',
            'تنوع كبير في العقارات المعروضة وأسعار تنافسية.',
            'المكتب يوفر كل المعلومات بشفافية تامة. تعامل محترم.',
            'خبرة واضحة في السوق العقاري. نصائحهم كانت قيمة جداً.',
        ];

        $neutralComments = [
            'تعامل جيد بشكل عام، لكن الأسعار مرتفعة قليلاً.',
            'المكتب جيد لكن يحتاج تحسين في سرعة الرد على الاستفسارات.',
            'العقارات المعروضة جيدة لكن الخيارات محدودة في بعض المناطق.',
            'تجربة مقبولة. الخدمة عادية ولا شيء مميز.',
        ];

        $negativeComments = [
            'تأخر في الرد على الاتصالات. يحتاج تحسين في خدمة العملاء.',
            'الأسعار المعلنة تختلف عن الواقع. يجب التحقق قبل الزيارة.',
            'تجربة غير مرضية. لم يلتزموا بالموعد المحدد.',
        ];

        $reviewCount = 0;

        foreach ($offices as $office) {
            $numReviews = rand(3, 8);

            for ($i = 0; $i < $numReviews; $i++) {
                $rating = $this->weightedRating();
                $reviewerName = $reviewerNames[rand(0, count($reviewerNames) - 1)];

                $comment = match(true) {
                    $rating >= 4 => $positiveComments[rand(0, count($positiveComments) - 1)],
                    $rating === 3 => $neutralComments[rand(0, count($neutralComments) - 1)],
                    default => $negativeComments[rand(0, count($negativeComments) - 1)],
                };

                Review::create([
                    'office_id' => $office->id,
                    'reviewer_name' => $reviewerName,
                    'reviewer_phone' => '+9647' . rand(700, 899) . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                    'rating' => $rating,
                    'comment' => $comment,
                    'is_approved' => rand(0, 10) > 2, // 80% approved
                    'is_visible' => rand(0, 10) > 1, // 90% visible
                ]);

                $reviewCount++;
            }
        }

        $this->command->info("✅ تم إنشاء {$reviewCount} تقييم");
    }

    /**
     * توليد تقييم مرجح (أغلب التقييمات إيجابية)
     */
    private function weightedRating(): int
    {
        $rand = rand(1, 100);
        return match(true) {
            $rand <= 5 => 1,
            $rand <= 10 => 2,
            $rand <= 25 => 3,
            $rand <= 55 => 4,
            default => 5,
        };
    }
}
