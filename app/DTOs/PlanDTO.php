<?php

namespace App\DTOs;

use App\Models\Plan;
use Carbon\Carbon;

class PlanDTO extends BaseDTO
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $slug,
        public ?string $description,
        public float $price_monthly,
        public float $price_quarterly,
        public float $price_semi_annual,
        public float $price_annual,
        public int $max_properties,
        public int $max_employees,
        public int $trial_days,
        public ?array $features,
        public int $priority_level,
        public bool $is_active,
        public bool $is_visible,
        public ?int $created_by,
        public ?string $created_by_name,
        public ?int $updated_by,
        public ?string $updated_by_name,
        public Carbon $created_at,
        public Carbon $updated_at,
        // حقول إضافية
        public bool $is_unlimited_properties,
        public bool $is_unlimited_employees,
        public bool $has_trial,
        public int $subscriptions_count,
    ) {}

    public static function fromModel(Plan $plan): self
    {
        return new self(
            id: $plan->id,
            name: $plan->name,
            slug: $plan->slug,
            description: $plan->description,
            price_monthly: $plan->price_monthly,
            price_quarterly: $plan->price_quarterly,
            price_semi_annual: $plan->price_semi_annual,
            price_annual: $plan->price_annual,
            max_properties: $plan->max_properties,
            max_employees: $plan->max_employees,
            trial_days: $plan->trial_days,
            features: $plan->features,
            priority_level: $plan->priority_level,
            is_active: $plan->is_active,
            is_visible: $plan->is_visible,
            created_by: $plan->created_by,
            created_by_name: $plan->creator?->name,
            updated_by: $plan->updated_by,
            updated_by_name: $plan->updater?->name,
            created_at: $plan->created_at,
            updated_at: $plan->updated_at,
            is_unlimited_properties: $plan->isUnlimitedProperties(),
            is_unlimited_employees: $plan->isUnlimitedEmployees(),
            has_trial: $plan->hasTrial(),
            subscriptions_count: $plan->subscriptions()->count(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price_monthly' => $this->price_monthly,
            'price_quarterly' => $this->price_quarterly,
            'price_semi_annual' => $this->price_semi_annual,
            'price_annual' => $this->price_annual,
            'max_properties' => $this->max_properties,
            'max_employees' => $this->max_employees,
            'trial_days' => $this->trial_days,
            'features' => $this->features,
            'priority_level' => $this->priority_level,
            'is_active' => $this->is_active,
            'is_visible' => $this->is_visible,
            'created_by' => $this->created_by,
            'created_by_name' => $this->created_by_name,
            'updated_by' => $this->updated_by,
            'updated_by_name' => $this->updated_by_name,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'is_unlimited_properties' => $this->is_unlimited_properties,
            'is_unlimited_employees' => $this->is_unlimited_employees,
            'has_trial' => $this->has_trial,
            'subscriptions_count' => $this->subscriptions_count,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price_monthly' => $this->price_monthly,
            'price_annual' => $this->price_annual,
            'max_properties' => $this->max_properties,
            'max_employees' => $this->max_employees,
            'priority_level' => $this->priority_level,
            'is_active' => $this->is_active,
            'is_visible' => $this->is_visible,
            'is_unlimited_properties' => $this->is_unlimited_properties,
            'is_unlimited_employees' => $this->is_unlimited_employees,
            'subscriptions_count' => $this->subscriptions_count,
        ];
    }
}
