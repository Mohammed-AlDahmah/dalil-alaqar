<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PropertyType;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $propertyTypes = [
            [
                'name' => 'شقة',
                'icon' => 'fa-building',
                'description' => 'شقة سكنية',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'فيلا',
                'icon' => 'fa-home',
                'description' => 'فيلا مستقلة',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'دوبلكس',
                'icon' => 'fa-home-lg-alt',
                'description' => 'دوبلكس (طابقين)',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'أرض',
                'icon' => 'fa-map',
                'description' => 'أرض للبيع',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'هنجر/مستودع',
                'icon' => 'fa-warehouse',
                'description' => 'هنجر أو مستودع تجاري',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'محل تجاري',
                'icon' => 'fa-store',
                'description' => 'محل تجاري',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'مكتب',
                'icon' => 'fa-briefcase',
                'description' => 'مكتب إداري',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'عمارة',
                'icon' => 'fa-building',
                'description' => 'عمارة كاملة',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'استراحة/مزرعة',
                'icon' => 'fa-tree',
                'description' => 'استراحة أو مزرعة',
                'order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'قصر',
                'icon' => 'fa-crown',
                'description' => 'قصر فاخر',
                'order' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($propertyTypes as $type) {
            PropertyType::create($type);
        }
    }
}
