<?php

namespace Database\Seeders;

use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VehicleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'MPV',
                'description' => 'Multi-Purpose Vehicle, mobil keluarga berkapasitas besar dan hemat bahan bakar.',
                'base_fare' => 450000.00,
            ],
            [
                'name' => 'SUV',
                'description' => 'Sport Utility Vehicle, tangguh di segala medan dengan kenyamanan premium.',
                'base_fare' => 700000.00,
            ],
            [
                'name' => 'Sedan',
                'description' => 'Mobil sedan dengan performa tinggi, kenyamanan prima, dan gaya elegan.',
                'base_fare' => 600000.00,
            ],
            [
                'name' => 'Hatchback',
                'description' => 'Mobil perkotaan yang lincah, kompak, dan mudah diparkir.',
                'base_fare' => 350000.00,
            ],
        ];

        foreach ($categories as $category) {
            VehicleCategory::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'base_fare' => $category['base_fare'],
                ]
            );
        }
    }
}
