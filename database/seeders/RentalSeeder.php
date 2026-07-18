<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Rental;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $avanza = Vehicle::where('license_plate', 'B 1234 ABC')->first();
        $fortuner = Vehicle::where('license_plate', 'B 5678 DEF')->first();
        $xpander = Vehicle::where('license_plate', 'B 9012 GHI')->first();

        // Fetch drivers
        $budi = Driver::where('name', 'Budi Santoso')->first();
        $joko = Driver::where('name', 'Joko Purwanto')->first();
        $slamet = Driver::where('name', 'Slamet Riyadi')->first();

        if (! $avanza || ! $budi) {
            return;
        }

        // Rental 1: Completed — Budi rents Avanza
        Rental::updateOrCreate(
            ['driver_id' => $budi->id, 'vehicle_id' => $avanza->id],
            [
                'driver_id' => $budi->id,
                'vehicle_id' => $avanza->id,
                'booking_date' => now()->subDays(10),
                'start_date' => now()->subDays(8),
                'end_date' => now()->subDays(5),
                'actual_return_date' => now()->subDays(5),
                'start_mileage' => 35000,
                'end_mileage' => 35450,
                'total_price' => 3 * 350000, // 3 days × Rp350.000
                'status' => 'Completed',
            ]
        );

        // Rental 2: Ongoing — Joko rents Fortuner
        if ($joko && $fortuner) {
            $rental2 = Rental::updateOrCreate(
                ['driver_id' => $joko->id, 'vehicle_id' => $fortuner->id],
                [
                    'driver_id' => $joko->id,
                    'vehicle_id' => $fortuner->id,
                    'booking_date' => now()->subDays(2),
                    'start_date' => now()->subDay(),
                    'end_date' => now()->addDays(2),
                    'actual_return_date' => null,
                    'start_mileage' => 22000,
                    'end_mileage' => null,
                    'total_price' => 3 * 750000,
                    'status' => 'Ongoing',
                ]
            );

            // Reflect status changes on vehicle and driver
            if ($rental2->wasRecentlyCreated || $rental2->status === 'Ongoing') {
                $fortuner->update(['status' => 'Rented']);
                $joko->update(['status' => 'OnTrip']);
            }
        }

        // Rental 3: Pending — Slamet rents Xpander
        if ($slamet && $xpander) {
            Rental::updateOrCreate(
                ['driver_id' => $slamet->id, 'vehicle_id' => $xpander->id],
                [
                    'driver_id' => $slamet->id,
                    'vehicle_id' => $xpander->id,
                    'booking_date' => now(),
                    'start_date' => now()->addDay(),
                    'end_date' => now()->addDays(4),
                    'actual_return_date' => null,
                    'start_mileage' => 0,
                    'end_mileage' => null,
                    'total_price' => 4 * 450000,
                    'status' => 'Pending',
                ]
            );
        }
    }
}
