<?php

use App\Models\Driver;
use App\Models\User;
use Database\Seeders\DriverSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(DriverSeeder::class);

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see driver list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('driver.index'));

    $response->assertStatus(200);
    $response->assertSee('Budi Santoso');
    $response->assertSee('Joko Purwanto');
});

test('Admin can create a new driver and user account is auto-created', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('driver.store'), [
            'name' => 'Roni Wijaya',
            'email' => 'roni.driver@gmail.com',
            'phone' => '081355554444',
            'nik' => '3273010101019999',
            'address' => 'Jl. Kebon Jeruk No. 12',
            'sim_number' => 'SIM-A-007654321',
            'sim_type' => 'A',
            'status' => 'Available',
            'password' => 'password123',
        ]);

    $response->assertRedirect(route('driver.index'));

    // Driver record created
    $this->assertDatabaseHas('drivers', [
        'name' => 'Roni Wijaya',
        'nik' => '3273010101019999',
        'sim_type' => 'A',
    ]);

    // User account auto-created with Driver role
    $this->assertDatabaseHas('users', [
        'email' => 'roni.driver@gmail.com',
        'role' => 'Driver',
    ]);
});

test('Admin cannot create driver with duplicate email', function () {
    $response = $this->actingAs($this->admin)
        ->post(route('driver.store'), [
            'name' => 'Duplikat Driver',
            'email' => 'driver@gmail.com', // already seeded
            'phone' => '082100001111',
            'nik' => '3273010101019998',
            'address' => 'Jl. Kebon Jeruk No. 13',
            'sim_number' => 'SIM-A-000000001',
            'sim_type' => 'A',
            'status' => 'Available',
            'password' => 'password123',
        ]);

    $response->assertSessionHasErrors('email');
});

test('Admin can update driver details and status', function () {
    $driver = Driver::where('status', 'Available')->first();

    $response = $this->actingAs($this->admin)
        ->put(route('driver.update', $driver), [
            'name' => 'Budi Santoso U',
            'phone' => $driver->phone,
            'nik' => '3273010101011111',
            'address' => 'Jl. Baru No. 1',
            'sim_number' => $driver->sim_number,
            'sim_type' => $driver->sim_type,
            'status' => 'OnTrip',
        ]);

    $response->assertRedirect(route('driver.index'));
    $this->assertDatabaseHas('drivers', [
        'id' => $driver->id,
        'name' => 'Budi Santoso U',
        'nik' => '3273010101011111',
        'status' => 'OnTrip',
    ]);
});

test('Deleting a driver also deletes the linked user account', function () {
    $user = User::create([
        'name' => 'Temp Driver',
        'email' => 'temp.driver@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'Driver',
        'email_verified_at' => now(),
    ]);

    $driver = Driver::create([
        'user_id' => $user->id,
        'name' => 'Temp Driver',
        'phone' => '08999991234',
        'nik' => '3273010101010000',
        'address' => 'Jl. Temp No. 1',
        'sim_number' => 'SIM-A-TEMP001',
        'sim_type' => 'A',
        'status' => 'Inactive',
    ]);

    $response = $this->actingAs($this->admin)
        ->delete(route('driver.destroy', $driver));

    $response->assertRedirect(route('driver.index'));
    $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});
