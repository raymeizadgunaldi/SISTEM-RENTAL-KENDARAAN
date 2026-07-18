<?php

use App\Models\Driver;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DriverSeeder;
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

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see rental list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('rental.index'));

    $response->assertStatus(200);
    $response->assertSee('Transaksi Sewa');
});

test('Admin can create a new rental booking', function () {
    $driver = Driver::where('name', 'Budi Santoso')->first();
    $vehicle = Vehicle::where('status', 'Available')->first();

    $response = $this->actingAs($this->admin)
        ->post(route('rental.store'), [
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
            'start_date' => now()->addDays(5)->format('Y-m-d'),
            'end_date' => now()->addDays(8)->format('Y-m-d'),
        ]);

    $response->assertRedirect(route('rental.index'));
    $this->assertDatabaseHas('rentals', [
        'driver_id' => $driver->id,
        'vehicle_id' => $vehicle->id,
        'status' => 'Pending',
    ]);
});

test('Admin can approve a Pending rental', function () {
    $rental = Rental::where('status', 'Pending')->first();

    $response = $this->actingAs($this->admin)
        ->patch(route('rental.approve', $rental));

    $response->assertRedirect(route('rental.show', $rental));
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Approved',
    ]);
});

test('Admin can checkout an Approved rental and vehicle becomes Rented', function () {
    // First approve a pending rental
    $rental = Rental::where('status', 'Pending')->first();
    $rental->update(['status' => 'Approved']);

    $response = $this->actingAs($this->admin)
        ->patch(route('rental.checkout', $rental), [
            'start_mileage' => 50000,
        ]);

    $response->assertRedirect(route('rental.show', $rental));
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Ongoing',
        'start_mileage' => 50000,
    ]);
    $this->assertDatabaseHas('vehicles', [
        'id' => $rental->vehicle_id,
        'status' => 'Rented',
    ]);
});

test('Admin can checkin an Ongoing rental and vehicle becomes Available', function () {
    $rental = Rental::where('status', 'Ongoing')->first();
    $startMileage = $rental->start_mileage;

    $response = $this->actingAs($this->admin)
        ->patch(route('rental.checkin', $rental), [
            'end_mileage' => $startMileage + 300,
        ]);

    $response->assertRedirect(route('rental.show', $rental));
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Completed',
        'end_mileage' => $startMileage + 300,
    ]);
    $this->assertDatabaseHas('vehicles', [
        'id' => $rental->vehicle_id,
        'status' => 'Available',
        'current_mileage' => $startMileage + 300,
    ]);
});

test('Admin can cancel a Pending rental', function () {
    $rental = Rental::where('status', 'Pending')->first();

    $response = $this->actingAs($this->admin)
        ->patch(route('rental.cancel', $rental));

    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Cancelled',
    ]);
});

test('Cannot approve an already Approved rental', function () {
    $rental = Rental::where('status', 'Ongoing')->first();

    $response = $this->actingAs($this->admin)
        ->patch(route('rental.approve', $rental));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});
