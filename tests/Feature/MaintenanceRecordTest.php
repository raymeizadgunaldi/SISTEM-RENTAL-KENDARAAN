<?php

use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DriverSeeder;
use Database\Seeders\FuelLogSeeder;
use Database\Seeders\MaintenanceRecordSeeder;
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
    $this->seed(MaintenanceRecordSeeder::class);

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see maintenance record list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('maintenance-record.index'));

    $response->assertStatus(200);
    $response->assertSee('Jadwal & Riwayat Perawatan');
});

test('Admin can schedule a new maintenance', function () {
    $vehicle = Vehicle::first();

    $response = $this->actingAs($this->admin)
        ->post(route('maintenance-record.store'), [
            'vehicle_id' => $vehicle->id,
            'maintenance_type' => 'Routine',
            'description' => 'Servis berkala 30.000 km.',
            'scheduled_date' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'workshop_name' => 'Toyota Sentul',
            'status' => 'Scheduled',
        ]);

    $response->assertRedirect(route('maintenance-record.index', ['status' => 'Scheduled']));
    $this->assertDatabaseHas('maintenance_records', [
        'vehicle_id' => $vehicle->id,
        'workshop_name' => 'Toyota Sentul',
        'status' => 'Scheduled',
    ]);
});

test('Starting scheduled maintenance sets vehicle status to Maintenance', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update(['status' => 'Available']);

    $record = MaintenanceRecord::create([
        'vehicle_id' => $vehicle->id,
        'maintenance_type' => 'Routine',
        'description' => 'Ganti Oli',
        'scheduled_date' => now(),
        'workshop_name' => 'Auto2000',
        'status' => 'Scheduled',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('maintenance-record.start', $record));

    $response->assertRedirect(route('maintenance-record.show', $record));
    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record->id,
        'status' => 'InProgress',
    ]);
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'Maintenance',
    ]);
});

test('Completing in progress maintenance sets vehicle status to Available and updates last_service_mileage', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update([
        'status' => 'Maintenance',
        'current_mileage' => 15000,
        'last_service_mileage' => 10000,
    ]);

    $record = MaintenanceRecord::create([
        'vehicle_id' => $vehicle->id,
        'maintenance_type' => 'Routine',
        'description' => 'Ganti Oli',
        'scheduled_date' => now()->subDay(),
        'workshop_name' => 'Auto2000',
        'status' => 'InProgress',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('maintenance-record.complete', $record), [
            'cost' => 500000,
            'completed_date' => now()->format('Y-m-d H:i:s'),
        ]);

    $response->assertRedirect(route('maintenance-record.show', $record));
    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record->id,
        'status' => 'Completed',
        'cost' => 500000,
    ]);
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'Available',
        'last_service_mileage' => 15000, // matches current_mileage
    ]);
});

test('Admin can edit a maintenance record', function () {
    $record = MaintenanceRecord::first();

    $response = $this->actingAs($this->admin)
        ->put(route('maintenance-record.update', $record), [
            'vehicle_id' => $record->vehicle_id,
            'maintenance_type' => 'Repair',
            'description' => 'Deskripsi Baru',
            'scheduled_date' => $record->scheduled_date->format('Y-m-d H:i:s'),
            'workshop_name' => 'Bengkel Baru',
            'status' => 'Scheduled',
        ]);

    $response->assertRedirect(route('maintenance-record.show', $record));
    $this->assertDatabaseHas('maintenance_records', [
        'id' => $record->id,
        'description' => 'Deskripsi Baru',
        'workshop_name' => 'Bengkel Baru',
    ]);
});

test('Admin can delete a maintenance record', function () {
    $record = MaintenanceRecord::first();

    $response = $this->actingAs($this->admin)
        ->delete(route('maintenance-record.destroy', $record));

    $response->assertRedirect(route('maintenance-record.index'));
    $this->assertDatabaseMissing('maintenance_records', ['id' => $record->id]);
});
