<?php

namespace App\DTOs;

class PropertyDTO extends BaseDTO
{
    public ?int $id;
    public ?int $office_id;
    public ?string $office_name;
    public ?string $office_phone;
    public ?string $office_whatsapp_number;
    public ?int $property_type_id;
    public ?string $property_type_name;
    public ?int $offer_type_id;
    public ?string $offer_type_name;
    public ?string $title;
    public ?string $description;
    public ?string $reference_number;
    public ?float $price;
    public ?bool $price_negotiable;
    public ?int $governorate_id;
    public ?string $governorate_name;
    public ?int $district_id;
    public ?string $district_name;
    public ?int $neighborhood_id;
    public ?string $neighborhood_name;
    public ?string $address;
    public ?float $latitude;
    public ?float $longitude;
    public ?string $status;
    public ?int $views_count;
    public ?string $published_at;
    public ?array $images;
    public ?string $primary_image;
    public ?int $created_by;
    public ?string $creator_name;
    public ?int $updated_by;
    public ?string $updater_name;
    public ?string $created_at;
    public ?string $updated_at;
    public ?string $deleted_at;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->office_id = $data['office_id'] ?? null;
        $this->office_name = $data['office_name'] ?? $data['office']['name'] ?? null;
        $this->office_phone = $data['office_phone'] ?? $data['office']['phone'] ?? null;
        $this->office_whatsapp_number = $data['office_whatsapp_number'] ?? $data['office']['whatsapp_number'] ?? null;
        $this->property_type_id = $data['property_type_id'] ?? null;
        $this->property_type_name = $data['property_type_name'] ?? $data['property_type']['name'] ?? null;
        $this->offer_type_id = $data['offer_type_id'] ?? null;
        $this->offer_type_name = $data['offer_type_name'] ?? $data['offer_type']['name'] ?? null;
        $this->title = $data['title'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->reference_number = $data['reference_number'] ?? null;
        $this->price = isset($data['price']) ? (float) $data['price'] : null;
        $this->price_negotiable = $data['price_negotiable'] ?? false;
        $this->governorate_id = $data['governorate_id'] ?? null;
        $this->governorate_name = $data['governorate_name'] ?? $data['governorate']['name_ar'] ?? null;
        $this->district_id = $data['district_id'] ?? null;
        $this->district_name = $data['district_name'] ?? $data['district']['name_ar'] ?? null;
        $this->neighborhood_id = $data['neighborhood_id'] ?? null;
        $this->neighborhood_name = $data['neighborhood_name'] ?? $data['neighborhood']['name_ar'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->latitude = isset($data['latitude']) ? (float) $data['latitude'] : null;
        $this->longitude = isset($data['longitude']) ? (float) $data['longitude'] : null;
        $this->status = $data['status'] ?? 'available';
        $this->views_count = $data['views_count'] ?? 0;
        $this->published_at = $data['published_at'] ?? null;

        // Images
        $this->images = $data['images'] ?? [];
        $this->primary_image = $data['primary_image'] ?? $data['primary_image']['image_path'] ?? null;

        // Audit fields
        $this->created_by = $data['created_by'] ?? null;
        $this->creator_name = $data['creator_name'] ?? $data['creator']['name'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
        $this->updater_name = $data['updater_name'] ?? $data['updater']['name'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
        $this->deleted_at = $data['deleted_at'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'office_id' => $this->office_id,
            'office_name' => $this->office_name,
            'office_phone' => $this->office_phone,
            'office_whatsapp_number' => $this->office_whatsapp_number,
            'property_type_id' => $this->property_type_id,
            'property_type_name' => $this->property_type_name,
            'offer_type_id' => $this->offer_type_id,
            'offer_type_name' => $this->offer_type_name,
            'title' => $this->title,
            'description' => $this->description,
            'reference_number' => $this->reference_number,
            'price' => $this->price,
            'price_negotiable' => $this->price_negotiable,
            'governorate_id' => $this->governorate_id,
            'governorate_name' => $this->governorate_name,
            'district_id' => $this->district_id,
            'district_name' => $this->district_name,
            'neighborhood_id' => $this->neighborhood_id,
            'neighborhood_name' => $this->neighborhood_name,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => $this->status,
            'views_count' => $this->views_count,
            'published_at' => $this->published_at,
            'images' => $this->images,
            'primary_image' => $this->primary_image,
            'created_by' => $this->created_by,
            'creator_name' => $this->creator_name,
            'updated_by' => $this->updated_by,
            'updater_name' => $this->updater_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
