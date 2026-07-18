<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $drivers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'driver@gmail.com', // existing user from UserSeeder
                'phone' => '081298765432',
                'sim_number' => 'SIM-A-001234567',
                'sim_type' => 'A',
                'status' => 'Available',
            ],
            [
                'name' => 'Joko Purwanto',
                'email' => 'joko.driver@gmail.com',
                'phone' => '082187654321',
                'sim_number' => 'SIM-B1-009876543',
                'sim_type' => 'B1',
                'status' => 'OnTrip',
            ],
            [
                'name' => 'Slamet Riyadi',
                'email' => 'slamet.driver@gmail.com',
                'phone' => '083176543210',
                'sim_number' => 'SIM-B2-008765432',
                'sim_type' => 'B2',
                'status' => 'Inactive',
            ],
        ];

        foreach ($drivers as $driverData) {
            // Find existing user or create new one with Driver role
            $user = User::firstOrCreate(
                ['email' => $driverData['email']],
                [
                    'name' => $driverData['name'],
                    'email' => $driverData['email'],
                    'password' => Hash::make('password'),
                    'role' => 'Driver',
                    'email_verified_at' => now(),
                ]
            );

            Driver::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'user_id' => $user->id,
                    'name' => $driverData['name'],
                    'phone' => $driverData['phone'],
                    'sim_number' => $driverData['sim_number'],
                    'sim_type' => $driverData['sim_type'],
                    'nik' => '327301' . rand(1000000000, 9999999999),
                    'address' => 'Jl. Driver Sejahtera No. ' . rand(1, 100),
                    'status' => $driverData['status'],
                ]
            );
        }
    }
}
