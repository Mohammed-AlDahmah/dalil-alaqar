<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SubscriptionService;

class CheckExpiredSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'التحقق من الاشتراكات المنتهية وتحديث حالتها';

    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        parent::__construct();
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 جاري التحقق من الاشتراكات المنتهية...');

        $expiredCount = $this->subscriptionService->checkExpiredSubscriptions();

        if ($expiredCount > 0) {
            $this->info("✅ تم تحديث {$expiredCount} اشتراك منتهي");
        } else {
            $this->info('✅ لا توجد اشتراكات منتهية');
        }

        // عرض الاشتراكات القريبة من الانتهاء
        $expiringSoon = $this->subscriptionService->getExpiringSoon(7);

        if ($expiringSoon->count() > 0) {
            $this->warn("⚠️  يوجد {$expiringSoon->count()} اشتراك قريب من الانتهاء (خلال 7 أيام):");
            
            foreach ($expiringSoon as $subscription) {
                $daysRemaining = $subscription->daysRemaining();
                $this->line("  - {$subscription->office->name}: باقي {$daysRemaining} يوم");
            }
        }

        return Command::SUCCESS;
    }
}
