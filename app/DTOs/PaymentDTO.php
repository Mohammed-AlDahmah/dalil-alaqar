<?php

namespace App\DTOs;

use App\Models\Payment;

class PaymentDTO extends BaseDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $office_id,
        public readonly ?string $office_name,
        public readonly ?int $subscription_id,
        public readonly ?int $plan_id,
        public readonly ?string $plan_name,
        public readonly ?string $billing_period,
        public readonly ?float $amount,
        public readonly ?string $payment_method,
        public readonly ?string $payment_proof,
        public readonly ?string $payment_date,
        public readonly ?string $payment_status,
        public readonly ?int $confirmed_by,
        public readonly ?string $confirmed_by_name,
        public readonly ?string $confirmed_at,
        public readonly ?string $rejection_reason,
        public readonly ?int $created_by,
        public readonly ?string $created_by_name,
        public readonly ?string $created_at,
        public readonly ?string $updated_at,
    ) {}

    public static function fromModel(Payment $payment): self
    {
        return new self(
            id: $payment->id,
            office_id: $payment->office_id,
            office_name: $payment->office?->name,
            subscription_id: $payment->subscription_id,
            plan_id: $payment->plan_id,
            plan_name: $payment->plan?->name,
            billing_period: $payment->billing_period,
            amount: $payment->amount,
            payment_method: $payment->payment_method,
            payment_proof: $payment->payment_proof,
            payment_date: $payment->payment_date?->format('Y-m-d'),
            payment_status: $payment->payment_status,
            confirmed_by: $payment->confirmed_by,
            confirmed_by_name: $payment->confirmedBy?->name,
            confirmed_at: $payment->confirmed_at?->format('Y-m-d H:i:s'),
            rejection_reason: $payment->rejection_reason,
            created_by: $payment->created_by,
            created_by_name: $payment->creator?->name,
            created_at: $payment->created_at?->format('Y-m-d H:i:s'),
            updated_at: $payment->updated_at?->format('Y-m-d H:i:s'),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'office_id' => $this->office_id,
            'office_name' => $this->office_name,
            'subscription_id' => $this->subscription_id,
            'plan_id' => $this->plan_id,
            'plan_name' => $this->plan_name,
            'billing_period' => $this->billing_period,
            'billing_period_label' => $this->getBillingPeriodLabel(),
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->getPaymentMethodLabel(),
            'payment_proof' => $this->payment_proof,
            'payment_proof_url' => $this->payment_proof ? asset('storage/' . $this->payment_proof) : null,
            'payment_date' => $this->payment_date,
            'payment_status' => $this->payment_status,
            'payment_status_label' => $this->getPaymentStatusLabel(),
            'confirmed_by' => $this->confirmed_by,
            'confirmed_by_name' => $this->confirmed_by_name,
            'confirmed_at' => $this->confirmed_at,
            'rejection_reason' => $this->rejection_reason,
            'created_by' => $this->created_by,
            'created_by_name' => $this->created_by_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'office_name' => $this->office_name,
            'plan_name' => $this->plan_name,
            'billing_period' => $this->billing_period,
            'billing_period_label' => $this->getBillingPeriodLabel(),
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'payment_method_label' => $this->getPaymentMethodLabel(),
            'payment_date' => $this->payment_date,
            'payment_status' => $this->payment_status,
            'payment_status_label' => $this->getPaymentStatusLabel(),
            'created_at' => $this->created_at,
        ];
    }

    private function getBillingPeriodLabel(): string
    {
        return match($this->billing_period) {
            'trial' => 'تجريبي',
            'monthly' => 'شهري',
            'quarterly' => 'ربع سنوي',
            'semi_annual' => 'نصف سنوي',
            'annual' => 'سنوي',
            default => $this->billing_period ?? '',
        };
    }

    private function getPaymentMethodLabel(): string
    {
        return match($this->payment_method) {
            'cash' => 'نقدي',
            'bank_transfer' => 'تحويل بنكي',
            default => $this->payment_method ?? '',
        };
    }

    private function getPaymentStatusLabel(): string
    {
        return match($this->payment_status) {
            'pending' => 'معلق',
            'confirmed' => 'مؤكد',
            'rejected' => 'مرفوض',
            default => $this->payment_status ?? '',
        };
    }
}
