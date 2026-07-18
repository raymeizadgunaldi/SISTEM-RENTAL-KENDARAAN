<?php

use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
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

    $this->admin = User::where('role', 'Admin')->first();
});

// ─── Vehicle Categories ────────────────────────────────────────────────────────

test('Admin can see vehicle category list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('vehicle-category.index'));

    $response->assertStatus(200);
    $response->assertSee('MPV');
    $response->assertSee('SUV');
});

test('Admin can create a new vehicle category', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('vehicle-category.store'), [
            'name' => 'Logistik',
            'base_fare' => 800000,
            'description' => 'Kendaraan niaga untuk pengiriman barang.',
        ]);

    $response->assertRedirect(route('vehicle-category.index'));
    $this->assertDatabaseHas('vehicle_categories', [
        'name' => 'Logistik',
        'slug' => 'logistik',
        'base_fare' => 800000,
    ]);
});

test('Admin can update a vehicle category', function () {
    $category = VehicleCategory::where('slug', 'mpv')->first();

    $response = $this->actingAs($this->admin)
        ->put(route('vehicle-category.update', $category), [
            'name' => 'MPV Premium',
            'base_fare' => 500000,
            'description' => 'Kategori MPV kelas premium.',
        ]);

    $response->assertRedirect(route('vehicle-category.index'));
    $this->assertDatabaseHas('vehicle_categories', [
        'id' => $category->id,
        'name' => 'MPV Premium',
        'slug' => 'mpv-premium',
    ]);
});

test('Admin can delete a vehicle category', function () {
    $category = VehicleCategory::create([
        'name' => 'Temporary',
        'slug' => 'temporary',
        'base_fare' => 100000,
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('vehicle-category.destroy', $category));

    $response->assertRedirect(route('vehicle-category.index'));
    $this->assertDatabaseMissing('vehicle_categories', ['id' => $category->id]);
});

// ─── Vehicles ─────────────────────────────────────────────────────────────────

test('Admin can see vehicle list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('vehicle.index'));

    $response->assertStatus(200);
    $response->assertSee('Toyota');
    $response->assertSee('Avanza');
    $response->assertSee('B 1234 ABC');
});

test('Admin can create a new vehicle', function () {
    $category = VehicleCategory::where('slug', 'suv')->first();

    $response = $this->actingAs($this->admin)
        ->post(route('vehicle.store'), [
            'category_id' => $category->id,
            'brand' => 'Hyundai',
            'model' => 'Tucson',
            'license_plate' => 'B 9999 TST',
            'year' => 2024,
            'color' => 'White',
            'status' => 'Available',
            'fuel_type' => 'Gasoline',
            'current_mileage' => 0,
            'last_service_mileage' => 0,
        ]);

    $response->assertRedirect(route('vehicle.index'));
    $this->assertDatabaseHas('vehicles', [
        'brand' => 'Hyundai',
        'model' => 'Tucson',
        'license_plate' => 'B 9999 TST',
    ]);
});

test('Admin cannot create vehicle with duplicate license plate', function () {
    $category = VehicleCategory::where('slug', 'mpv')->first();

    $response = $this->actingAs($this->admin)
        ->post(route('vehicle.store'), [
            'category_id' => $category->id,
            'brand' => 'Toyota',
            'model' => 'Avanza',
            'license_plate' => 'B 1234 ABC', // already exists
            'year' => 2022,
            'color' => 'Silver',
            'status' => 'Available',
            'fuel_type' => 'Gasoline',
            'current_mileage' => 0,
        ]);

    $response->assertSessionHasErrors('license_plate');
});

test('Admin can update vehicle status', function () {
    $vehicle = Vehicle::where('license_plate', 'B 1234 ABC')->first();

    $response = $this->actingAs($this->admin)
        ->put(route('vehicle.update', $vehicle), [
            'category_id' => $vehicle->category_id,
            'brand' => $vehicle->brand,
            'model' => $vehicle->model,
            'license_plate' => $vehicle->license_plate,
            'year' => $vehicle->year,
            'color' => $vehicle->color,
            'status' => 'Maintenance', // change status
            'fuel_type' => $vehicle->fuel_type,
            'current_mileage' => $vehicle->current_mileage,
        ]);

    $response->assertRedirect(route('vehicle.index'));
    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'status' => 'Maintenance',
    ]);
});

test('Admin can delete a vehicle', function () {
    $category = VehicleCategory::where('slug', 'hatchback')->first();
    $vehicle = Vehicle::create([
        'category_id' => $category->id,
        'brand' => 'Daihatsu',
        'model' => 'Ayla',
        'license_plate' => 'B 0001 DEL',
        'year' => 2020,
        'color' => 'White',
        'status' => 'Available',
        'fuel_type' => 'Gasoline',
        'current_mileage' => 5000,
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('vehicle.destroy', $vehicle));

    $response->assertRedirect(route('vehicle.index'));
    $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
});
