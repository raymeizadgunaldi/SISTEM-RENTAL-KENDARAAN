<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\VehicleCategorySeeder;
use Database\Seeders\VehicleSeeder;
use Database\Seeders\DriverSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\FuelLogSeeder;
use Database\Seeders\MaintenanceRecordSeeder;
use Database\Seeders\DamageReportSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\InsuranceRecordSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            VehicleCategorySeeder::class,
            VehicleSeeder::class,
            DriverSeeder::class,
            RentalSeeder::class,
            FuelLogSeeder::class,
            MaintenanceRecordSeeder::class,
            DamageReportSeeder::class,
            PaymentSeeder::class,
            InsuranceRecordSeeder::class,
        ]);
    }
}
