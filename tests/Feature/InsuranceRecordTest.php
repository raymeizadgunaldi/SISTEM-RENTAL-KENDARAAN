<?php

use App\Models\InsuranceRecord;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DamageReportSeeder;
use Database\Seeders\DriverSeeder;
use Database\Seeders\FuelLogSeeder;
use Database\Seeders\InsuranceRecordSeeder;
use Database\Seeders\MaintenanceRecordSeeder;
use Database\Seeders\PaymentSeeder;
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
    $this->seed(PaymentSeeder::class);
    $this->seed(InsuranceRecordSeeder::class);

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see insurance record list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('insurance-record.index'));

    $response->assertStatus(200);
    $response->assertSee('Asuransi Kendaraan');
    $response->assertSee('Garda Oto');
});

test('Expired insurance warning alert is shown', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('insurance-record.index'));

    // Honda Civic policy expires 2026-08-01 — within 30 days from July 18
    $response->assertSee('Allianz Indonesia');
    $response->assertSee('hari lagi');
});

test('Admin can add a new Active insurance policy', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();

    $response = $this->actingAs($this->admin)
        ->post(route('insurance-record.store'), [
            'vehicle_id' => $vehicle->id,
            'provider_name' => 'BRI Asuransi',
            'policy_number' => 'BRI-1234567-2026',
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'premium_cost' => 2800000,
            'coverage_details' => 'TLO - kehilangan dan kerusakan total.',
        ]);

    $response->assertRedirect(route('insurance-record.index'));
    $this->assertDatabaseHas('insurance_records', [
        'policy_number' => 'BRI-1234567-2026',
        'status' => 'Active',
    ]);
});

test('Storing a policy with past end_date auto-sets status to Expired', function () {
    $vehicle = Vehicle::first();

    $response = $this->actingAs($this->admin)
        ->post(route('insurance-record.store'), [
            'vehicle_id' => $vehicle->id,
            'provider_name' => 'Old Provider',
            'policy_number' => 'OLD-0000001-2020',
            'start_date' => '2020-01-01',
            'end_date' => '2021-01-01', // Past date
            'premium_cost' => 1000000,
            'coverage_details' => 'TLO expired.',
        ]);

    $response->assertRedirect(route('insurance-record.index'));
    $this->assertDatabaseHas('insurance_records', [
        'policy_number' => 'OLD-0000001-2020',
        'status' => 'Expired',
    ]);
});

test('Admin can edit an insurance record', function () {
    $record = InsuranceRecord::where('policy_number', 'GO-8891223-2025')->first();

    $response = $this->actingAs($this->admin)
        ->put(route('insurance-record.update', $record), [
            'vehicle_id' => $record->vehicle_id,
            'provider_name' => 'Garda Oto Updated',
            'policy_number' => $record->policy_number,
            'start_date' => $record->start_date->format('Y-m-d'),
            'end_date' => $record->end_date->format('Y-m-d'),
            'premium_cost' => 3800000,
            'coverage_details' => $record->coverage_details,
        ]);

    $response->assertRedirect(route('insurance-record.show', $record));
    $this->assertDatabaseHas('insurance_records', [
        'id' => $record->id,
        'provider_name' => 'Garda Oto Updated',
        'premium_cost' => 3800000,
    ]);
});

test('Admin can delete an insurance record', function () {
    $record = InsuranceRecord::first();

    $response = $this->actingAs($this->admin)
        ->delete(route('insurance-record.destroy', $record));

    $response->assertRedirect(route('insurance-record.index'));
    $this->assertDatabaseMissing('insurance_records', ['id' => $record->id]);
});

test('Policy number must be unique', function () {
    $vehicle = Vehicle::first();

    $response = $this->actingAs($this->admin)
        ->post(route('insurance-record.store'), [
            'vehicle_id' => $vehicle->id,
            'provider_name' => 'Duplicate Provider',
            'policy_number' => 'GO-8891223-2025', // Already exists in seeder
            'start_date' => now()->format('Y-m-d'),
            'end_date' => now()->addYear()->format('Y-m-d'),
            'premium_cost' => 1000000,
            'coverage_details' => 'Duplicate.',
        ]);

    $response->assertSessionHasErrors('policy_number');
});
