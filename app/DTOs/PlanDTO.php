<?php

namespace App\DTOs;

use App\Models\Plan;

class PlanDTO extends BaseDTO
{
    public ?int $id;
    public ?string $name;
    public ?string $slug;
    public ?string $description;
    public ?float $price_monthly;
    public ?float $price_quarterly;
    public ?float $price_semi_annual;
    public ?float $price_annual;
    public ?int $max_properties;
    public ?int $max_employees;
    public ?int $trial_days;
    public ?array $features;
    public ?int $priority_level;
    public ?bool $is_active;
    public ?bool $is_visible;
    public ?int $created_by;
    public ?string $created_by_name;
    public ?int $updated_by;
    public ?string $updated_by_name;
    public ?string $created_at;
    public ?string $updated_at;
    public ?bool $is_unlimited_properties;
    public ?bool $is_unlimited_employees;
    public ?bool $has_trial;
    public ?int $subscriptions_count;
    public ?array $currency;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->slug = $data['slug'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->currency = $data['currency'] ?? null;
        $this->price_monthly = $data['price_monthly'] ?? null;
        $this->price_quarterly = $data['price_quarterly'] ?? null;
        $this->price_semi_annual = $data['price_semi_annual'] ?? null;
        $this->price_annual = $data['price_annual'] ?? null;
        $this->max_properties = $data['max_properties'] ?? null;
        $this->max_employees = $data['max_employees'] ?? null;
        $this->trial_days = $data['trial_days'] ?? null;
        $this->features = $data['features'] ?? null;
        $this->priority_level = $data['priority_level'] ?? null;
        $this->is_active = $data['is_active'] ?? null;
        $this->is_visible = $data['is_visible'] ?? null;
        $this->created_by = $data['created_by'] ?? null;
        $this->created_by_name = $data['created_by_name'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
        $this->updated_by_name = $data['updated_by_name'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
        $this->is_unlimited_properties = $data['is_unlimited_properties'] ?? null;
        $this->is_unlimited_employees = $data['is_unlimited_employees'] ?? null;
        $this->has_trial = $data['has_trial'] ?? null;
        $this->subscriptions_count = $data['subscriptions_count'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Plan $plan */
        $plan = $model;
        return new self([
            'id' => $plan->id,
            'name' => $plan->name,
            'slug' => $plan->slug,
            'description' => $plan->description,
            'currency' => $plan->currency ? [
                'id' => $plan->currency->id,
                'name' => $plan->currency->name,
                'code' => $plan->currency->code,
                'symbol' => $plan->currency->symbol,
            ] : null,
            'price_monthly' => $plan->price_monthly,
            'price_quarterly' => $plan->price_quarterly,
            'price_semi_annual' => $plan->price_semi_annual,
            'price_annual' => $plan->price_annual,
            'max_properties' => $plan->max_properties,
            'max_employees' => $plan->max_employees,
            'trial_days' => $plan->trial_days,
            'features' => $plan->features,
            'priority_level' => $plan->priority_level,
            'is_active' => $plan->is_active,
            'is_visible' => $plan->is_visible,
            'created_by' => $plan->created_by,
            'created_by_name' => $plan->creator?->name,
            'updated_by' => $plan->updated_by,
            'updated_by_name' => $plan->updater?->name,
            'created_at' => $plan->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $plan->updated_at?->format('Y-m-d H:i:s'),
            'is_unlimited_properties' => $plan->isUnlimitedProperties(),
            'is_unlimited_employees' => $plan->isUnlimitedEmployees(),
            'has_trial' => $plan->hasTrial(),
            'subscriptions_count' => $plan->subscriptions()->count(),
        ]);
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
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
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
            'currency' => $this->currency,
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
