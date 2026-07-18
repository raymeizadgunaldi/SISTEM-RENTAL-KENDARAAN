<?php

namespace Database\Seeders;

use App\Models\DamageReport;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class DamageReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $avanza = Vehicle::where('license_plate', 'B 1234 ABC')->first();
        $civic = Vehicle::where('license_plate', 'B 3456 JKL')->first();

        $budiUser = User::where('email', 'driver@gmail.com')->first();
        $adminUser = User::where('role', 'Superadmin')->first() ?: User::where('role', 'Admin')->first();

        // Rental for Budi Santoso (completed)
        $rental = Rental::whereHas('driver', fn($q) => $q->where('name', 'Budi Santoso'))
            ->where('vehicle_id', $avanza?->id)
            ->first();

        if ($avanza && $budiUser) {
            DamageReport::updateOrCreate(
                [
                    'vehicle_id' => $avanza->id,
                    'description' => 'Baret halus pada bumper depan sebelah kanan bawah.'
                ],
                [
                    'vehicle_id' => $avanza->id,
                    'rental_id' => $rental?->id,
                    'reported_by' => $budiUser->id,
                    'report_date' => now()->subDays(5),
                    'description' => 'Baret halus pada bumper depan sebelah kanan bawah.',
                    'severity' => 'Low',
                    'status' => 'Ignored',
                    'photos' => ['img/damage_reports/avanza_baret.jpg'],
                ]
            );
        }

        if ($civic && $adminUser) {
            DamageReport::updateOrCreate(
                [
                    'vehicle_id' => $civic->id,
                    'description' => 'Penyok cukup besar pada pintu pengemudi akibat terbentur pilar garasi.'
                ],
                [
                    'vehicle_id' => $civic->id,
                    'rental_id' => null,
                    'reported_by' => $adminUser->id,
                    'report_date' => now()->subDays(2),
                    'description' => 'Penyok cukup besar pada pintu pengemudi akibat terbentur pilar garasi.',
                    'severity' => 'Medium',
                    'status' => 'Investigating',
                    'photos' => ['img/damage_reports/civic_penyok.jpg'],
                ]
            );

            // Set civic vehicle status to Maintenance since status is Investigating and severity is Medium
            $civic->update(['status' => 'Maintenance']);
        }
    }
}
