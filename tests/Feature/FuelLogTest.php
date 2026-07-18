<?php

use App\Models\Driver;
use App\Models\FuelLog;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DriverSeeder;
use Database\Seeders\FuelLogSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VehicleCategorySeeder;
use Database\Seeders\VehicleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(VehicleCategorySeeder::class);
    $this->seed(VehicleSeeder::class);
    $this->seed(DriverSeeder::class);
    $this->seed(RentalSeeder::class);
    $this->seed(FuelLogSeeder::class);

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see fuel log list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('fuel-log.index'));

    $response->assertStatus(200);
    $response->assertSee('Toyota Avanza');
    $response->assertSee('Budi Santoso');
});

test('Admin can create a new fuel log and vehicle odometer is updated', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $initialMileage = $vehicle->current_mileage;

    $newOdometer = $initialMileage + 200;

    $response = $this->actingAs($this->admin)
        ->post(route('fuel-log.store'), [
            'vehicle_id' => $vehicle->id,
            'driver_id' => null,
            'log_date' => now()->format('Y-m-d H:i:s'),
            'liters' => 30.0,
            'cost' => 375000,
            'odometer' => $newOdometer,
        ]);

    $response->assertRedirect(route('fuel-log.index'));

    $this->assertDatabaseHas('fuel_logs', [
        'vehicle_id' => $vehicle->id,
        'liters' => 30.0,
        'odometer' => $newOdometer,
    ]);

    // Odometer auto-updated on vehicle record
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'current_mileage' => $newOdometer,
    ]);
});

test('Vehicle odometer is NOT updated when logged odometer is lower than current', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update(['current_mileage' => 50000]);

    $response = $this->actingAs($this->admin)
        ->post(route('fuel-log.store'), [
            'vehicle_id' => $vehicle->id,
            'driver_id' => null,
            'log_date' => now()->format('Y-m-d H:i:s'),
            'liters' => 20.0,
            'cost' => 250000,
            'odometer' => 30000, // lower than current
        ]);

    $response->assertRedirect(route('fuel-log.index'));

    // Current mileage should remain at 50000
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'current_mileage' => 50000,
    ]);
});

test('Admin can update a fuel log', function () {
    $log = FuelLog::first();

    $response = $this->actingAs($this->admin)
        ->put(route('fuel-log.update', $log), [
            'vehicle_id' => $log->vehicle_id,
            'driver_id' => $log->driver_id,
            'log_date' => $log->log_date->format('Y-m-d H:i:s'),
            'liters' => 35.0,
            'cost' => 437500,
            'odometer' => $log->odometer,
        ]);

    $response->assertRedirect(route('fuel-log.index'));
    $this->assertDatabaseHas('fuel_logs', [
        'id' => $log->id,
        'liters' => 35.0,
        'cost' => 437500,
    ]);
});

test('Admin can delete a fuel log', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $driver = Driver::first();

    $log = FuelLog::create([
        'vehicle_id' => $vehicle->id,
        'driver_id' => $driver->id,
        'log_date' => now(),
        'liters' => 15.0,
        'cost' => 187500,
        'odometer' => 99999,
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('fuel-log.destroy', $log));

    $response->assertRedirect(route('fuel-log.index'));
    $this->assertDatabaseMissing('fuel_logs', ['id' => $log->id]);
});
