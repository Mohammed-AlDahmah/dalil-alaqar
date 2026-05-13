<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OfferType;

class OfferTypeSeeder extends Seeder
{
    public function run(): void
    {
        $offerTypes = [
            [
                'name' => 'للبيع',
                'is_active' => true,
            ],
            [
                'name' => 'للإيجار',
                'is_active' => true,
            ],
        ];

        foreach ($offerTypes as $type) {
            OfferType::create($type);
        }
    }
}
