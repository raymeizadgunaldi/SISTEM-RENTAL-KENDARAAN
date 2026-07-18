<?php

use App\Models\User;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
    $this->seed(UserSeeder::class);
});

test('Superadmin can see user management list', function () {
    $superadmin = User::where('role', 'Superadmin')->first();

    $response = $this->actingAs($superadmin)
        ->get(route('user.index'));

    $response->assertStatus(200);
    $response->assertSee('Raymeizad Gunaldi');
    $response->assertSee('John Doe');
    $response->assertSee('Budi Santoso');
});

test('Superadmin can create new user with Driver role', function () {
    $superadmin = User::where('role', 'Superadmin')->first();

    $response = $this->actingAs($superadmin)
        ->post(route('user.store'), [
            'name' => 'Test Driver',
            'email' => 'testdriver@gmail.com',
            'role' => 'Driver',
            'password' => 'password',
            'passwordconfirm' => 'password',
        ]);

    $response->assertRedirect(route('user.index'));
    $this->assertDatabaseHas('users', [
        'name' => 'Test Driver',
        'email' => 'testdriver@gmail.com',
        'role' => 'Driver',
    ]);
});

test('Superadmin can update user role', function () {
    $superadmin = User::where('role', 'Superadmin')->first();
    $driver = User::where('role', 'Driver')->first();

    $response = $this->actingAs($superadmin)
        ->put(route('user.update', $driver), [
            'name' => $driver->name,
            'email' => $driver->email,
            'role' => 'Admin', // update role to Admin
        ]);

    $response->assertRedirect(route('user.index'));
    $this->assertDatabaseHas('users', [
        'id' => $driver->id,
        'role' => 'Admin',
    ]);
});

test('Superadmin can delete user', function () {
    $superadmin = User::where('role', 'Superadmin')->first();
    $driver = User::where('role', 'Driver')->first();

    $response = $this->actingAs($superadmin)
        ->delete(route('user.destroy', $driver));

    $response->assertRedirect(route('user.index'));
    $this->assertDatabaseMissing('users', [
        'id' => $driver->id,
    ]);
});
