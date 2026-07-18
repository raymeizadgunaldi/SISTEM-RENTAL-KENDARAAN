<?php

use App\Models\User;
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

test('Admin can view dashboard with all KPI stats', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('dashboard.index'));

    $response->assertStatus(200);
    $response->assertSee('Dashboard');
    $response->assertSee('Total Armada');
    $response->assertSee('Sewa Aktif');
    $response->assertSee('Pendapatan');
    $response->assertSee('Total Driver');
});

test('Dashboard contains chart data variables', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('dashboard.index'));

    $response->assertStatus(200);
    $response->assertSee('fleetChart');
    $response->assertSee('financeChart');
});

test('Admin can view report page with default date range', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('report.index'));

    $response->assertStatus(200);
    $response->assertSee('Laporan Operasional');
    $response->assertSee('Total Pendapatan Sewa');
    $response->assertSee('Biaya Bahan Bakar');
    $response->assertSee('Biaya Servis/Perawatan');
    $response->assertSee('Laba / Rugi Bersih');
});

test('Admin can filter report by date range', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('report.index', [
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
        ]));

    $response->assertStatus(200);
    $response->assertSee('2026-01-01');
    $response->assertSee('2026-12-31');
});
