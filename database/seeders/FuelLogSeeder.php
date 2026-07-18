<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class FuelLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $avanza = Vehicle::where('license_plate', 'B 1234 ABC')->first();
        $fortuner = Vehicle::where('license_plate', 'B 5678 DEF')->first();

        $budi = Driver::whereHas('user', fn($q) => $q->where('email', 'driver@gmail.com'))->first();
        $joko = Driver::whereHas('user', fn($q) => $q->where('email', 'joko.driver@gmail.com'))->first();

        if ($avanza && $budi) {
            FuelLog::updateOrCreate(
                ['vehicle_id' => $avanza->id, 'log_date' => '2026-07-19 08:30:00'],
                [
                    'vehicle_id' => $avanza->id,
                    'driver_id' => $budi->id,
                    'log_date' => '2026-07-19 08:30:00',
                    'liters' => 25.5,
                    'cost' => 320000.00,
                    'odometer' => 12650,
                    'receipt_image_path' => null,
                ]
            );
        }

        if ($fortuner && $joko) {
            FuelLog::updateOrCreate(
                ['vehicle_id' => $fortuner->id, 'log_date' => '2026-07-20 10:15:00'],
                [
                    'vehicle_id' => $fortuner->id,
                    'driver_id' => $joko->id,
                    'log_date' => '2026-07-20 10:15:00',
                    'liters' => 50.0,
                    'cost' => 725000.00,
                    'odometer' => 25200,
                    'receipt_image_path' => null,
                ]
            );
        }
    }
}
