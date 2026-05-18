<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('💰 إنشاء العملات...');

        $currencies = [
            [
                'name' => 'دينار عراقي',
                'name_en' => 'Iraqi Dinar',
                'code' => 'IQD',
                'symbol' => 'د.ع',
                'exchange_rate' => 1.0000,
                'is_default' => true,
                'is_active' => true,
                'decimal_places' => 0,
                'position' => 'after',
            ],
            [
                'name' => 'دولار أمريكي',
                'name_en' => 'US Dollar',
                'code' => 'USD',
                'symbol' => '$',
                'exchange_rate' => 1310.0000,
                'is_default' => false,
                'is_active' => true,
                'decimal_places' => 2,
                'position' => 'before',
            ],
            [
                'name' => 'يورو',
                'name_en' => 'Euro',
                'code' => 'EUR',
                'symbol' => '€',
                'exchange_rate' => 1420.0000,
                'is_default' => false,
                'is_active' => true,
                'decimal_places' => 2,
                'position' => 'before',
            ],
            [
                'name' => 'دينار كويتي',
                'name_en' => 'Kuwaiti Dinar',
                'code' => 'KWD',
                'symbol' => 'د.ك',
                'exchange_rate' => 4260.0000,
                'is_default' => false,
                'is_active' => true,
                'decimal_places' => 3,
                'position' => 'after',
            ],
            [
                'name' => 'ليرة تركية',
                'name_en' => 'Turkish Lira',
                'code' => 'TRY',
                'symbol' => '₺',
                'exchange_rate' => 40.0000,
                'is_default' => false,
                'is_active' => false,
                'decimal_places' => 2,
                'position' => 'before',
            ],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(
                ['code' => $currency['code']],
                $currency
            );
        }

        $this->command->info('✅ تم إنشاء ' . count($currencies) . ' عملات');
    }
}
