<?php

namespace Database\Seeders;

use App\Models\ReportCategory;
use Illuminate\Database\Seeder;

class ReportCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electricity',
                'slug' => 'electricity',
                'icon' => 'lightning-charge-fill',
                'description' => 'Electricity availability and power outages.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Internet',
                'slug' => 'internet',
                'icon' => 'wifi',
                'description' => 'Internet connectivity and network availability.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Water',
                'slug' => 'water',
                'icon' => 'droplet-fill',
                'description' => 'Water supply and distribution updates.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Fuel',
                'slug' => 'fuel',
                'icon' => 'fuel-pump-fill',
                'description' => 'Fuel availability, shortages and queues.',
                'sort_order' => 4,
            ],
            [
                'name' => 'ATM / POS',
                'slug' => 'atm-pos',
                'icon' => 'credit-card-fill',
                'description' => 'ATM functionality and POS cash availability.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Traffic',
                'slug' => 'traffic',
                'icon' => 'car-front-fill',
                'description' => 'Traffic congestion and road conditions.',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {
            ReportCategory::updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
