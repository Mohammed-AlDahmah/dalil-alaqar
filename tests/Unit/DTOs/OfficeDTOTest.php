<?php

namespace Tests\Unit\DTOs;

use App\DTOs\OfficeDTO;
use PHPUnit\Framework\TestCase;

class OfficeDTOTest extends TestCase
{
    private function sampleData(): array
    {
        return [
            'id' => 1,
            'name' => 'مكتب العقار الذهبي',
            'slug' => 'golden-realty',
            'logo' => 'offices/logo.png',
            'email' => 'info@golden.com',
            'phone' => '0501234567',
            'whatsapp_number' => '0501234567',
            'commercial_license' => 'CR-12345',
            'description' => 'مكتب عقاري متميز',
            'website' => 'https://golden.com',
            'facebook' => 'https://facebook.com/golden',
            'instagram' => 'https://instagram.com/golden',
            'twitter' => 'https://twitter.com/golden',
            'governorate_id' => 1,
            'governorate' => ['id' => 1, 'name_ar' => 'بغداد', 'name_en' => 'Baghdad'],
            'district_id' => 2,
            'district' => ['id' => 2, 'name_ar' => 'الكرخ', 'name_en' => 'Karkh'],
            'address' => 'شارع الرشيد',
            'latitude' => 33.3152,
            'longitude' => 44.3661,
            'subscription_type' => 'premium',
            'subscription_start_date' => '2024-01-01',
            'subscription_end_date' => '2024-12-31',
            'max_properties' => 100,
            'is_verified' => true,
            'verification_date' => '2024-01-15',
            'rating' => 4.5,
            'total_ratings' => 25,
            'total_properties' => 50,
            'total_views' => 1000,
            'status' => 'active',
            'subscription' => [
                'id' => 1,
                'plan_name' => 'Premium',
                'billing_period' => 'annual',
                'start_date' => '2024-01-01',
                'end_date' => '2024-12-31',
                'status' => 'active',
            ],
            'created_at' => '2024-01-01 10:00:00',
            'updated_at' => '2024-06-15 14:30:00',
        ];
    }

    public function test_from_array_creates_dto_with_all_properties(): void
    {
        $data = $this->sampleData();
        $dto = OfficeDTO::fromArray($data);

        $this->assertInstanceOf(OfficeDTO::class, $dto);
        $this->assertEquals(1, $dto->id);
        $this->assertEquals('مكتب العقار الذهبي', $dto->name);
        $this->assertEquals('golden-realty', $dto->slug);
        $this->assertEquals('info@golden.com', $dto->email);
        $this->assertEquals('active', $dto->status);
        $this->assertTrue($dto->is_verified);
    }

    public function test_to_array_returns_all_fields(): void
    {
        $data = $this->sampleData();
        $dto = OfficeDTO::fromArray($data);
        $result = $dto->toArray();

        $this->assertIsArray($result);
        $this->assertEquals($data['id'], $result['id']);
        $this->assertEquals($data['name'], $result['name']);
        $this->assertEquals($data['slug'], $result['slug']);
        $this->assertEquals($data['logo'], $result['logo']);
        $this->assertEquals($data['email'], $result['email']);
        $this->assertEquals($data['phone'], $result['phone']);
        $this->assertEquals($data['governorate'], $result['governorate']);
        $this->assertEquals($data['district'], $result['district']);
        $this->assertEquals($data['status'], $result['status']);
        $this->assertEquals($data['subscription'], $result['subscription']);
        $this->assertEquals($data['created_at'], $result['created_at']);
        $this->assertEquals($data['updated_at'], $result['updated_at']);
    }

    public function test_to_index_array_returns_subset_of_fields(): void
    {
        $data = $this->sampleData();
        $dto = OfficeDTO::fromArray($data);
        $result = $dto->toIndexArray();

        $expectedKeys = [
            'id', 'name', 'email', 'phone', 'logo',
            'governorate', 'district', 'rating', 'total_properties',
            'is_verified', 'status', 'subscription', 'created_at',
        ];

        $this->assertEquals($expectedKeys, array_keys($result));
        $this->assertEquals($data['id'], $result['id']);
        $this->assertEquals($data['name'], $result['name']);
        $this->assertEquals($data['email'], $result['email']);
        $this->assertEquals($data['governorate'], $result['governorate']);
        $this->assertEquals($data['subscription'], $result['subscription']);
    }

    public function test_from_array_handles_missing_keys_gracefully(): void
    {
        $dto = OfficeDTO::fromArray(['id' => 5, 'name' => 'Test']);

        $this->assertEquals(5, $dto->id);
        $this->assertEquals('Test', $dto->name);
        $this->assertNull($dto->slug);
        $this->assertNull($dto->email);
        $this->assertNull($dto->status);
        $this->assertNull($dto->subscription);
    }

    public function test_from_array_handles_empty_array(): void
    {
        $dto = OfficeDTO::fromArray([]);

        $this->assertNull($dto->id);
        $this->assertNull($dto->name);
        $this->assertNull($dto->status);
    }

    public function test_to_array_round_trip_preserves_data(): void
    {
        $data = $this->sampleData();
        $dto = OfficeDTO::fromArray($data);
        $result = $dto->toArray();

        // All keys from the original data should be present in the output
        foreach ($data as $key => $value) {
            $this->assertArrayHasKey($key, $result, "Key '$key' missing from toArray() output");
            $this->assertEquals($value, $result[$key], "Value mismatch for key '$key'");
        }
    }

    public function test_constructor_accepts_array_parameter(): void
    {
        $data = $this->sampleData();
        $dto = new OfficeDTO($data);

        $this->assertEquals($data['id'], $dto->id);
        $this->assertEquals($data['name'], $dto->name);
        $this->assertEquals($data['status'], $dto->status);
    }
}
