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
                'name' => 'ريال يمني',
                'name_en' => 'Yemeni Rial',
                'code' => 'YER',
                'symbol' => 'ر.ي',
                'exchange_rate' => 1.0000,
                'is_default' => false,
                'is_active' => true,
                'decimal_places' => 0,
                'position' => 'after',
            ],
            [
                'name' => 'دولار أمريكي',
                'name_en' => 'US Dollar',
                'code' => 'USD',
                'symbol' => '$',
                'exchange_rate' => 530.0000,
                'is_default' => false,
                'is_active' => true,
                'decimal_places' => 2,
                'position' => 'before',
            ],
            [
                'name' => 'ريال سعودي',
                'name_en' => 'Saudi Riyal',
                'code' => 'SAR',
                'symbol' => '⃁',
                'exchange_rate' => 141.0000,
                'is_default' => true,
                'is_active' => true,
                'decimal_places' => 2,
                'position' => 'after',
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
