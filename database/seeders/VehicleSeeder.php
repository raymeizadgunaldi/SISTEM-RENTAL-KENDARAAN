<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mpv = VehicleCategory::where('slug', 'mpv')->first();
        $suv = VehicleCategory::where('slug', 'suv')->first();
        $sedan = VehicleCategory::where('slug', 'sedan')->first();

        $vehicles = [
            [
                'category_id' => $mpv->id,
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'license_plate' => 'B 1234 ABC',
                'year' => 2022,
                'color' => 'Silver',
                'status' => 'Available',
                'fuel_type' => 'Gasoline',
                'current_mileage' => 12500,
                'last_service_mileage' => 10000,
            ],
            [
                'category_id' => $mpv->id,
                'brand' => 'Mitsubishi',
                'model' => 'Xpander',
                'license_plate' => 'B 5678 DEF',
                'year' => 2021,
                'color' => 'Black',
                'status' => 'Rented',
                'fuel_type' => 'Gasoline',
                'current_mileage' => 18200,
                'last_service_mileage' => 15000,
            ],
            [
                'category_id' => $suv->id,
                'brand' => 'Toyota',
                'model' => 'Fortuner',
                'license_plate' => 'B 9012 GHI',
                'year' => 2023,
                'color' => 'Dark Grey',
                'status' => 'Available',
                'fuel_type' => 'Diesel',
                'current_mileage' => 25000,
                'last_service_mileage' => 20000,
            ],
            [
                'category_id' => $sedan->id,
                'brand' => 'Honda',
                'model' => 'Civic',
                'license_plate' => 'B 3456 JKL',
                'year' => 2022,
                'color' => 'Red',
                'status' => 'Maintenance',
                'fuel_type' => 'Gasoline',
                'current_mileage' => 8400,
                'last_service_mileage' => 5000,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(
                ['license_plate' => $vehicle['license_plate']],
                $vehicle
            );
        }
    }
}
