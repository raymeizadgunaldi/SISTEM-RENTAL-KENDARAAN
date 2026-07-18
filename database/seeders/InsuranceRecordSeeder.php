<?php

namespace Database\Seeders;

use App\Models\InsuranceRecord;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class InsuranceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $avanza = Vehicle::where('license_plate', 'B 1234 ABC')->first();
        $civic = Vehicle::where('license_plate', 'B 3456 JKL')->first();
        $fortuner = Vehicle::where('license_plate', 'B 9012 GHI')->first();
        $xpander = Vehicle::where('license_plate', 'B 5678 DEF')->first();

        if ($avanza) {
            InsuranceRecord::updateOrCreate(
                ['policy_number' => 'GO-8891223-2025'],
                [
                    'vehicle_id' => $avanza->id,
                    'provider_name' => 'Garda Oto',
                    'policy_number' => 'GO-8891223-2025',
                    'start_date' => '2025-01-01',
                    'end_date' => '2026-12-31',
                    'premium_cost' => 3500000,
                    'coverage_details' => 'All Risk: Kerusakan tabrakan, lecet, banjir, pencurian/kehilangan.',
                    'status' => 'Active',
                ]
            );
        }

        if ($civic) {
            InsuranceRecord::updateOrCreate(
                ['policy_number' => 'AL-7729901-2025'],
                [
                    'vehicle_id' => $civic->id,
                    'provider_name' => 'Allianz Indonesia',
                    'policy_number' => 'AL-7729901-2025',
                    'start_date' => '2025-08-01',
                    'end_date' => '2026-08-01', // Habis ~14 hari dari Jul-18 → alert
                    'premium_cost' => 5500000,
                    'coverage_details' => 'Total Loss Only (TLO): Kerusakan > 75% atau kehilangan akibat pencurian.',
                    'status' => 'Active',
                ]
            );
        }

        if ($fortuner) {
            InsuranceRecord::updateOrCreate(
                ['policy_number' => 'AX-3312882-2025'],
                [
                    'vehicle_id' => $fortuner->id,
                    'provider_name' => 'AXA Mandiri',
                    'policy_number' => 'AX-3312882-2025',
                    'start_date' => '2025-02-01',
                    'end_date' => '2027-02-01',
                    'premium_cost' => 7200000,
                    'coverage_details' => 'All Risk: Perlindungan komprehensif termasuk banjir, huru-hara, TPL.',
                    'status' => 'Active',
                ]
            );
        }

        if ($xpander) {
            InsuranceRecord::updateOrCreate(
                ['policy_number' => 'JA-1102934-2024'],
                [
                    'vehicle_id' => $xpander->id,
                    'provider_name' => 'Jasindo',
                    'policy_number' => 'JA-1102934-2024',
                    'start_date' => '2024-05-01',
                    'end_date' => '2025-05-01', // Already expired
                    'premium_cost' => 4100000,
                    'coverage_details' => 'TLO: Perlindungan kehilangan dan kerusakan total.',
                    'status' => 'Expired',
                ]
            );
        }
    }
}
