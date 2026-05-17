<?php

namespace App\DTOs;

use App\Models\Office;

class OfficeDTO extends BaseDTO
{
    public $id;
    public $name;
    public $slug;
    public $logo;
    public $email;
    public $phone;
    public $whatsapp_number;
    public $commercial_license;
    public $description;
    public $website;
    public $facebook;
    public $instagram;
    public $twitter;
    public $governorate_id;
    public $governorate;
    public $district_id;
    public $district;
    public $address;
    public $latitude;
    public $longitude;
    public $subscription_type;
    public $subscription_start_date;
    public $subscription_end_date;
    public $max_properties;
    public $is_verified;
    public $verification_date;
    public $rating;
    public $total_ratings;
    public $total_properties;
    public $total_views;
    public $status;
    public $subscription;
    public $created_at;
    public $updated_at;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->slug = $data['slug'] ?? null;
        $this->logo = $data['logo'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->whatsapp_number = $data['whatsapp_number'] ?? null;
        $this->commercial_license = $data['commercial_license'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->website = $data['website'] ?? null;
        $this->facebook = $data['facebook'] ?? null;
        $this->instagram = $data['instagram'] ?? null;
        $this->twitter = $data['twitter'] ?? null;
        $this->governorate_id = $data['governorate_id'] ?? null;
        $this->governorate = $data['governorate'] ?? null;
        $this->district_id = $data['district_id'] ?? null;
        $this->district = $data['district'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->latitude = $data['latitude'] ?? null;
        $this->longitude = $data['longitude'] ?? null;
        $this->subscription_type = $data['subscription_type'] ?? null;
        $this->subscription_start_date = $data['subscription_start_date'] ?? null;
        $this->subscription_end_date = $data['subscription_end_date'] ?? null;
        $this->max_properties = $data['max_properties'] ?? null;
        $this->is_verified = $data['is_verified'] ?? null;
        $this->verification_date = $data['verification_date'] ?? null;
        $this->rating = $data['rating'] ?? null;
        $this->total_ratings = $data['total_ratings'] ?? null;
        $this->total_properties = $data['total_properties'] ?? null;
        $this->total_views = $data['total_views'] ?? null;
        $this->status = $data['status'] ?? null;
        $this->subscription = $data['subscription'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Office $office */
        $office = $model;
        $office->loadMissing(['governorate', 'district', 'subscription.plan']);

        return new static([
            'id' => $office->id,
            'name' => $office->name,
            'slug' => $office->slug,
            'logo' => $office->logo ? $office->logo : null,
            'email' => $office->email,
            'phone' => $office->phone,
            'whatsapp_number' => $office->whatsapp_number,
            'commercial_license' => $office->commercial_license,
            'description' => $office->description,
            'website' => $office->website,
            'facebook' => $office->facebook,
            'instagram' => $office->instagram,
            'twitter' => $office->twitter,
            'governorate_id' => $office->governorate_id,
            'governorate' => $office->governorate ? [
                'id' => $office->governorate->id,
                'name_ar' => $office->governorate->name_ar,
                'name_en' => $office->governorate->name_en,
            ] : null,
            'district_id' => $office->district_id,
            'district' => $office->district ? [
                'id' => $office->district->id,
                'name_ar' => $office->district->name_ar,
                'name_en' => $office->district->name_en,
            ] : null,
            'address' => $office->address,
            'latitude' => $office->latitude,
            'longitude' => $office->longitude,
            'subscription_type' => $office->subscription_type,
            'subscription_start_date' => $office->subscription_start_date?->format('Y-m-d'),
            'subscription_end_date' => $office->subscription_end_date?->format('Y-m-d'),
            'max_properties' => $office->max_properties,
            'is_verified' => $office->is_verified,
            'verification_date' => $office->verification_date?->format('Y-m-d'),
            'rating' => $office->rating,
            'total_ratings' => $office->total_ratings,
            'total_properties' => $office->total_properties,
            'total_views' => $office->total_views,
            'status' => $office->status,
            'subscription' => $office->subscription ? [
                'id' => $office->subscription->id,
                'plan_name' => $office->subscription->plan->name,
                'billing_period' => $office->subscription->billing_period,
                'start_date' => $office->subscription->start_date->format('Y-m-d'),
                'end_date' => $office->subscription->end_date->format('Y-m-d'),
                'status' => $office->subscription->status,
            ] : null,
            'created_at' => $office->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $office->updated_at?->format('Y-m-d H:i:s'),
        ]);
    }

    public static function fromArray(array $data): static
    {
        return new static($data);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'logo' => $this->logo,
            'email' => $this->email,
            'phone' => $this->phone,
            'whatsapp_number' => $this->whatsapp_number,
            'commercial_license' => $this->commercial_license,
            'description' => $this->description,
            'website' => $this->website,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'twitter' => $this->twitter,
            'governorate_id' => $this->governorate_id,
            'governorate' => $this->governorate,
            'district_id' => $this->district_id,
            'district' => $this->district,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'subscription_type' => $this->subscription_type,
            'subscription_start_date' => $this->subscription_start_date,
            'subscription_end_date' => $this->subscription_end_date,
            'max_properties' => $this->max_properties,
            'is_verified' => $this->is_verified,
            'verification_date' => $this->verification_date,
            'rating' => $this->rating,
            'total_ratings' => $this->total_ratings,
            'total_properties' => $this->total_properties,
            'total_views' => $this->total_views,
            'status' => $this->status,
            'subscription' => $this->subscription,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'logo' => $this->logo,
            'governorate' => $this->governorate,
            'district' => $this->district,
            'rating' => $this->rating,
            'total_properties' => $this->total_properties,
            'is_verified' => $this->is_verified,
            'status' => $this->status,
            'subscription' => $this->subscription,
            'created_at' => $this->created_at,
        ];
    }
}
