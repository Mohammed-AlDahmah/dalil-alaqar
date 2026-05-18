<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Office;
use App\Models\User;
use Illuminate\Support\Str;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('💬 إنشاء المحادثات والرسائل...');

        $offices = Office::where('status', 'active')->take(10)->get();

        $guestNames = [
            'أحمد العلي', 'محمد الحسيني', 'علي الموسوي', 'حسين الجبوري',
            'عمر الدليمي', 'كريم الشمري', 'سعد التميمي', 'فاضل العامري',
            'مصطفى الربيعي', 'حيدر الكناني', 'نبيل الزبيدي', 'طارق المالكي',
            'زينب الهاشمي', 'فاطمة الموسوي', 'نور الكاظمي', 'سارة العبادي',
            'هدى الحسيني', 'مريم الصدر', 'رقية العلوي', 'أم حسين',
        ];

        $subjects = [
            'استفسار عن شقة في المنصور',
            'أريد معلومات عن الفيلا المعروضة',
            'هل العقار متاح للمعاينة؟',
            'استفسار عن أسعار الإيجار',
            'أبحث عن أرض سكنية',
            'استفسار عن محل تجاري',
            'هل يمكن التفاوض على السعر؟',
            'أريد حجز موعد لمعاينة العقار',
            'استفسار عن مكتب للإيجار',
            'أبحث عن منزل في الكرادة',
            'هل تتوفر شقق مفروشة؟',
            'استفسار عن عمارة للاستثمار',
            'أريد تفاصيل أكثر عن العقار',
            'هل الموقع قريب من المدارس؟',
            'استفسار عن طريقة الدفع',
        ];

        $conversationCount = 0;
        $messageCount = 0;

        foreach ($offices as $officeIndex => $office) {
            $numConversations = rand(2, 4);

            for ($i = 0; $i < $numConversations; $i++) {
                $guestName = $guestNames[rand(0, count($guestNames) - 1)];
                $subject = $subjects[rand(0, count($subjects) - 1)];
                $type = ['guest_office', 'guest_office', 'whatsapp', 'in_app_chat'][rand(0, 3)];
                $status = rand(0, 10) > 3 ? 'open' : 'closed';
                $createdAt = now()->subDays(rand(1, 30))->subHours(rand(0, 23));

                $conversation = Conversation::create([
                    'type' => $type,
                    'subject' => $subject,
                    'office_id' => $office->id,
                    'guest_name' => $guestName,
                    'guest_phone' => '+9647' . rand(700, 899) . str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT),
                    'guest_email' => Str::slug($guestName) . rand(1, 99) . '@gmail.com',
                    'session_id' => $type !== 'guest_office' ? Str::random(32) : null,
                    'status' => $status,
                    'last_message_at' => $createdAt->copy()->addHours(rand(1, 48)),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt->copy()->addHours(rand(1, 48)),
                ]);

                // إنشاء رسائل للمحادثة
                $numMessages = rand(3, 8);
                $messageTime = $createdAt->copy();

                for ($j = 0; $j < $numMessages; $j++) {
                    $messageTime = $messageTime->copy()->addMinutes(rand(2, 120));
                    $isGuestMessage = $j % 2 === 0;

                    $body = $isGuestMessage
                        ? $this->getGuestMessage($j, $subject)
                        : $this->getOfficeReply($j);

                    Message::create([
                        'conversation_id' => $conversation->id,
                        'sender_type' => $isGuestMessage ? 'guest' : 'office',
                        'sender_id' => $isGuestMessage ? null : null,
                        'sender_name' => $isGuestMessage ? $guestName : $office->name,
                        'body' => $body,
                        'is_read' => $j < $numMessages - 1 || $status === 'closed',
                        'read_at' => ($j < $numMessages - 1 || $status === 'closed') ? $messageTime->copy()->addMinutes(rand(5, 60)) : null,
                        'created_at' => $messageTime,
                        'updated_at' => $messageTime,
                    ]);

                    $messageCount++;
                }

                $conversation->update(['last_message_at' => $messageTime]);
                $conversationCount++;
            }
        }

        $this->command->info("✅ تم إنشاء {$conversationCount} محادثة و {$messageCount} رسالة");
    }

    /**
     * رسائل الزائر
     */
    private function getGuestMessage(int $index, string $subject): string
    {
        $firstMessages = [
            "السلام عليكم، {$subject}",
            "مرحباً، أريد الاستفسار: {$subject}",
            "أهلاً، {$subject}. هل يمكنكم مساعدتي؟",
            "السلام عليكم ورحمة الله، {$subject}",
        ];

        $followUpMessages = [
            'شكراً لكم. هل يمكنني معاينة العقار غداً؟',
            'ما هو أقل سعر ممكن؟ هل السعر قابل للتفاوض؟',
            'هل يوجد موقف سيارات؟ وكم عدد الغرف بالضبط؟',
            'هل المنطقة هادئة؟ وما هي الخدمات القريبة؟',
            'أريد معرفة تفاصيل أكثر عن المساحة والتشطيبات',
            'هل يمكن الدفع بالأقساط؟',
            'متى يكون العقار جاهز للتسليم؟',
            'هل هناك عقارات مشابهة في نفس المنطقة؟',
            'شكراً جزيلاً. سأتواصل معكم قريباً إن شاء الله.',
            'ممتاز. هل يمكنكم إرسال صور إضافية؟',
        ];

        if ($index === 0) {
            return $firstMessages[rand(0, count($firstMessages) - 1)];
        }

        return $followUpMessages[rand(0, count($followUpMessages) - 1)];
    }

    /**
     * ردود المكتب
     */
    private function getOfficeReply(int $index): string
    {
        $replies = [
            'وعليكم السلام ورحمة الله. أهلاً بك. نعم العقار متاح حالياً.',
            'مرحباً بك. بالتأكيد يمكننا مساعدتك. العقار في موقع مميز جداً.',
            'السعر المعلن هو السعر النهائي، لكن يمكن التفاوض بشكل بسيط عند الجدية.',
            'نعم، يمكنك المعاينة في أي وقت خلال ساعات العمل من 9 صباحاً حتى 5 مساءً.',
            'المنطقة هادئة وقريبة من المدارس والأسواق والمستشفيات.',
            'المساحة الإجمالية 150 متر مربع، 3 غرف نوم، صالة كبيرة، ومطبخ مجهز.',
            'نعم يمكن الدفع بالأقساط بعد دفع 40% كدفعة أولى.',
            'العقار جاهز للتسليم الفوري. يمكنك الانتقال خلال أسبوع.',
            'بالتأكيد، سنرسل لك صور إضافية وفيديو للعقار.',
            'تفضل بزيارتنا في المكتب أو يمكننا ترتيب جولة في الموقع.',
            'نعم لدينا عقارات مشابهة. سأرسل لك قائمة بالخيارات المتاحة.',
            'شكراً لتواصلك. نحن بخدمتك في أي وقت.',
        ];

        return $replies[rand(0, count($replies) - 1)];
    }
}
