<?php

namespace App\DTOs;

use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionDTO extends BaseDTO
{
    public function __construct(
        public ?int $id,
        public int $office_id,
        public string $office_name,
        public int $plan_id,
        public string $plan_name,
        public string $billing_period,
        public string $billing_period_label,
        public Carbon $start_date,
        public Carbon $end_date,
        public ?Carbon $trial_ends_at,
        public string $status,
        public string $status_label,
        public ?string $notes,
        public ?int $cancelled_by,
        public ?string $cancelled_by_name,
        public ?Carbon $cancelled_at,
        public ?int $created_by,
        public ?string $created_by_name,
        public Carbon $created_at,
        public Carbon $updated_at,
        // حقول إضافية
        public int $days_remaining,
        public bool $is_active,
        public bool $is_expired,
        public bool $is_on_trial,
        public bool $is_expiring_soon,
    ) {}

    public static function fromModel(Subscription $subscription): self
    {
        return new self(
            id: $subscription->id,
            office_id: $subscription->office_id,
            office_name: $subscription->office->name ?? '',
            plan_id: $subscription->plan_id,
            plan_name: $subscription->plan->name ?? '',
            billing_period: $subscription->billing_period,
            billing_period_label: self::getBillingPeriodLabel($subscription->billing_period),
            start_date: $subscription->start_date,
            end_date: $subscription->end_date,
            trial_ends_at: $subscription->trial_ends_at,
            status: $subscription->status,
            status_label: self::getStatusLabel($subscription->status),
            notes: $subscription->notes,
            cancelled_by: $subscription->cancelled_by,
            cancelled_by_name: $subscription->cancelledBy?->name,
            cancelled_at: $subscription->cancelled_at,
            created_by: $subscription->created_by,
            created_by_name: $subscription->creator?->name,
            created_at: $subscription->created_at,
            updated_at: $subscription->updated_at,
            days_remaining: $subscription->daysRemaining(),
            is_active: $subscription->isActive(),
            is_expired: $subscription->isExpired(),
            is_on_trial: $subscription->isOnTrial(),
            is_expiring_soon: $subscription->isExpiringSoon(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'office_id' => $this->office_id,
            'office_name' => $this->office_name,
            'plan_id' => $this->plan_id,
            'plan_name' => $this->plan_name,
            'billing_period' => $this->billing_period,
            'billing_period_label' => $this->billing_period_label,
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'trial_ends_at' => $this->trial_ends_at?->format('Y-m-d H:i:s'),
            'status' => $this->status,
            'status_label' => $this->status_label,
            'notes' => $this->notes,
            'cancelled_by' => $this->cancelled_by,
            'cancelled_by_name' => $this->cancelled_by_name,
            'cancelled_at' => $this->cancelled_at?->format('Y-m-d H:i:s'),
            'created_by' => $this->created_by,
            'created_by_name' => $this->created_by_name,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'days_remaining' => $this->days_remaining,
            'is_active' => $this->is_active,
            'is_expired' => $this->is_expired,
            'is_on_trial' => $this->is_on_trial,
            'is_expiring_soon' => $this->is_expiring_soon,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'office_name' => $this->office_name,
            'plan_name' => $this->plan_name,
            'billing_period_label' => $this->billing_period_label,
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'status' => $this->status,
            'status_label' => $this->status_label,
            'days_remaining' => $this->days_remaining,
            'is_active' => $this->is_active,
            'is_expired' => $this->is_expired,
            'is_on_trial' => $this->is_on_trial,
            'is_expiring_soon' => $this->is_expiring_soon,
        ];
    }

    private static function getBillingPeriodLabel(string $period): string
    {
        return match($period) {
            'trial' => 'تجريبي',
            'monthly' => 'شهري',
            'quarterly' => 'ربع سنوي',
            'semi_annual' => 'نصف سنوي',
            'annual' => 'سنوي',
            default => $period,
        };
    }

    private static function getStatusLabel(string $status): string
    {
        return match($status) {
            'active' => 'نشط',
            'expired' => 'منتهي',
            'cancelled' => 'ملغي',
            'pending' => 'معلق',
            default => $status,
        };
    }
}
