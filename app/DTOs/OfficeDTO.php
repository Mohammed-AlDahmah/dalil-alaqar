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

    public function __construct(
        $id,
        $name,
        $slug,
        $logo,
        $email,
        $phone,
        $whatsapp_number,
        $commercial_license,
        $description,
        $website,
        $facebook,
        $instagram,
        $twitter,
        $governorate_id,
        $governorate,
        $district_id,
        $district,
        $address,
        $latitude,
        $longitude,
        $subscription_type,
        $subscription_start_date,
        $subscription_end_date,
        $max_properties,
        $is_verified,
        $verification_date,
        $rating,
        $total_ratings,
        $total_properties,
        $total_views,
        $status,
        $subscription,
        $created_at,
        $updated_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->slug = $slug;
        $this->logo = $logo;
        $this->email = $email;
        $this->phone = $phone;
        $this->whatsapp_number = $whatsapp_number;
        $this->commercial_license = $commercial_license;
        $this->description = $description;
        $this->website = $website;
        $this->facebook = $facebook;
        $this->instagram = $instagram;
        $this->twitter = $twitter;
        $this->governorate_id = $governorate_id;
        $this->governorate = $governorate;
        $this->district_id = $district_id;
        $this->district = $district;
        $this->address = $address;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->subscription_type = $subscription_type;
        $this->subscription_start_date = $subscription_start_date;
        $this->subscription_end_date = $subscription_end_date;
        $this->max_properties = $max_properties;
        $this->is_verified = $is_verified;
        $this->verification_date = $verification_date;
        $this->rating = $rating;
        $this->total_ratings = $total_ratings;
        $this->total_properties = $total_properties;
        $this->total_views = $total_views;
        $this->status = $status;
        $this->subscription = $subscription;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function fromModel(Office $office): self
    {
        $office->loadMissing(['governorate', 'district', 'subscription.plan']);

        return new self(
            $office->id,
            $office->name,
            $office->slug,
            $office->logo ? $office->logo : null,
            $office->email,
            $office->phone,
            $office->whatsapp_number,
            $office->commercial_license,
            $office->description,
            $office->website,
            $office->facebook,
            $office->instagram,
            $office->twitter,
            $office->governorate_id,
            $office->governorate ? [
                'id' => $office->governorate->id,
                'name_ar' => $office->governorate->name_ar,
                'name_en' => $office->governorate->name_en,
            ] : null,
            $office->district_id,
            $office->district ? [
                'id' => $office->district->id,
                'name_ar' => $office->district->name_ar,
                'name_en' => $office->district->name_en,
            ] : null,
            $office->address,
            $office->latitude,
            $office->longitude,
            $office->subscription_type,
            $office->subscription_start_date?->format('Y-m-d'),
            $office->subscription_end_date?->format('Y-m-d'),
            $office->max_properties,
            $office->is_verified,
            $office->verification_date?->format('Y-m-d'),
            $office->rating,
            $office->total_ratings,
            $office->total_properties,
            $office->total_views,
            $office->status,
            $office->subscription ? [
                'id' => $office->subscription->id,
                'plan_name' => $office->subscription->plan->name,
                'billing_period' => $office->subscription->billing_period,
                'start_date' => $office->subscription->start_date->format('Y-m-d'),
                'end_date' => $office->subscription->end_date->format('Y-m-d'),
                'status' => $office->subscription->status,
            ] : null,
            $office->created_at?->format('Y-m-d H:i:s'),
            $office->updated_at?->format('Y-m-d H:i:s')
        );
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
