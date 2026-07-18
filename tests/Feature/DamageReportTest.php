<?php

use App\Models\DamageReport;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DamageReportSeeder;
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
    $this->seed(DamageReportSeeder::class);

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see damage report list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('damage-report.index'));

    $response->assertStatus(200);
    $response->assertSee('Laporan Kerusakan Kendaraan');
});

test('Admin can submit a new damage report', function () {
    $vehicle = Vehicle::first();

    $response = $this->actingAs($this->admin)
        ->post(route('damage-report.store'), [
            'vehicle_id' => $vehicle->id,
            'rental_id' => null,
            'description' => 'Spion kanan patah',
            'severity' => 'Low',
        ]);

    $response->assertRedirect(route('damage-report.index'));
    $this->assertDatabaseHas('damage_reports', [
        'vehicle_id' => $vehicle->id,
        'description' => 'Spion kanan patah',
        'severity' => 'Low',
        'status' => 'Reported',
    ]);
});

test('Investigating medium severity report changes vehicle status to Maintenance', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update(['status' => 'Available']);

    $report = DamageReport::create([
        'vehicle_id' => $vehicle->id,
        'reported_by' => $this->admin->id,
        'report_date' => now(),
        'description' => 'Penyok pintu kanan',
        'severity' => 'Medium',
        'status' => 'Reported',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('damage-report.status', $report), [
            'status' => 'Investigating',
        ]);

    $response->assertRedirect(route('damage-report.show', $report));
    $this->assertDatabaseHas('damage_reports', [
        'id' => $report->id,
        'status' => 'Investigating',
    ]);
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'Maintenance',
    ]);
});

test('Investigating high severity report changes vehicle status to OutOfService', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update(['status' => 'Available']);

    $report = DamageReport::create([
        'vehicle_id' => $vehicle->id,
        'reported_by' => $this->admin->id,
        'report_date' => now(),
        'description' => 'Mesin jebol',
        'severity' => 'High',
        'status' => 'Reported',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('damage-report.status', $report), [
            'status' => 'Investigating',
        ]);

    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'OutOfService',
    ]);
});

test('Marking report as Repaired restores vehicle status to Available', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();
    $vehicle->update(['status' => 'Maintenance']);

    $report = DamageReport::create([
        'vehicle_id' => $vehicle->id,
        'reported_by' => $this->admin->id,
        'report_date' => now(),
        'description' => 'Penyok pintu kanan',
        'severity' => 'Medium',
        'status' => 'Investigating',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('damage-report.status', $report), [
            'status' => 'Repaired',
        ]);

    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'Available',
    ]);
});

test('Admin can delete a damage report', function () {
    $report = DamageReport::first();

    $response = $this->actingAs($this->admin)
        ->delete(route('damage-report.destroy', $report));

    $response->assertRedirect(route('damage-report.index'));
    $this->assertDatabaseMissing('damage_reports', ['id' => $report->id]);
});
