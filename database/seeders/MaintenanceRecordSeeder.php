<?php

namespace Database\Seeders;

use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class MaintenanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $avanza = Vehicle::where('license_plate', 'B 1234 ABC')->first();
        $civic = Vehicle::where('license_plate', 'B 3456 JKL')->first();

        if ($avanza) {
            MaintenanceRecord::updateOrCreate(
                [
                    'vehicle_id' => $avanza->id,
                    'scheduled_date' => '2026-07-10 08:00:00'
                ],
                [
                    'vehicle_id' => $avanza->id,
                    'maintenance_type' => 'Routine',
                    'description' => 'Ganti oli mesin Shell Helix, filter oli baru, cek angin ban.',
                    'cost' => 450000.00,
                    'scheduled_date' => '2026-07-10 08:00:00',
                    'completed_date' => '2026-07-10 12:00:00',
                    'workshop_name' => 'Auto2000 Cilandak',
                    'status' => 'Completed',
                ]
            );
        }

        if ($civic) {
            MaintenanceRecord::updateOrCreate(
                [
                    'vehicle_id' => $civic->id,
                    'scheduled_date' => '2026-07-18 09:00:00'
                ],
                [
                    'vehicle_id' => $civic->id,
                    'maintenance_type' => 'Repair',
                    'description' => 'Bunyi berdecit pada roda depan, ganti kampas rem depan kiri-kanan.',
                    'cost' => 1200000.00,
                    'scheduled_date' => '2026-07-18 09:00:00',
                    'completed_date' => null,
                    'workshop_name' => 'Honda Prima Fatmawati',
                    'status' => 'InProgress',
                ]
            );
        }
    }
}
