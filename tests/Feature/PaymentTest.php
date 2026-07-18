<?php

use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Database\Seeders\DamageReportSeeder;
use Database\Seeders\DriverSeeder;
use Database\Seeders\FuelLogSeeder;
use Database\Seeders\MaintenanceRecordSeeder;
use Database\Seeders\PaymentSeeder;
use Database\Seeders\RentalSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VehicleCategorySeeder;
use Database\Seeders\VehicleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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

    $this->admin = User::where('role', 'Admin')->first();
});

test('Admin can see payment list', function () {
    $response = $this->actingAs($this->admin)
        ->get(route('payment.index'));

    $response->assertStatus(200);
    $response->assertSee('Daftar Pembayaran');
});

test('Admin can upload a new payment', function () {
    Storage::fake('public');

    $rental = Rental::where('status', 'Pending')->first();

    $response = $this->actingAs($this->admin)
        ->post(route('payment.store'), [
            'rental_id' => $rental->id,
            'payment_method' => 'Bank Transfer',
            'amount' => $rental->total_price,
            'payment_proof' => UploadedFile::fake()->image('proof.jpg', 400, 600),
        ]);

    $response->assertRedirect(route('payment.index'));
    $this->assertDatabaseHas('payments', [
        'rental_id' => $rental->id,
        'payment_method' => 'Bank Transfer',
        'status' => 'Unpaid',
    ]);
});

test('Admin can verify an Unpaid payment and rental becomes Approved', function () {
    // Create an Unpaid payment linked to a Pending rental
    $rental = Rental::where('status', 'Pending')->first();
    $payment = Payment::create([
        'rental_id' => $rental->id,
        'payment_method' => 'Cash',
        'payment_date' => now(),
        'amount' => $rental->total_price,
        'status' => 'Unpaid',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('payment.verify', $payment));

    $response->assertRedirect(route('payment.show', $payment));
    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status' => 'Paid',
    ]);
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Approved',
    ]);
});

test('Admin can refund an Unpaid payment and rental becomes Cancelled', function () {
    $rental = Rental::where('status', 'Pending')->first();
    $payment = Payment::create([
        'rental_id' => $rental->id,
        'payment_method' => 'E-Wallet',
        'payment_date' => now(),
        'amount' => $rental->total_price,
        'status' => 'Unpaid',
    ]);

    $response = $this->actingAs($this->admin)
        ->patch(route('payment.refund', $payment));

    $response->assertRedirect(route('payment.show', $payment));
    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status' => 'Refunded',
    ]);
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Cancelled',
    ]);
});

test('Admin can refund a Paid payment and rental becomes Cancelled', function () {
    $payment = Payment::where('status', 'Paid')->first();
    $rental = $payment->rental;

    $response = $this->actingAs($this->admin)
        ->patch(route('payment.refund', $payment));

    $this->assertDatabaseHas('payments', [
        'id' => $payment->id,
        'status' => 'Refunded',
    ]);
    $this->assertDatabaseHas('rentals', [
        'id' => $rental->id,
        'status' => 'Cancelled',
    ]);
});

test('Cannot verify an already Paid payment', function () {
    $payment = Payment::where('status', 'Paid')->first();

    $response = $this->actingAs($this->admin)
        ->patch(route('payment.verify', $payment));

    $response->assertRedirect();
    $response->assertSessionHas('error');
});

test('Admin can delete a payment', function () {
    $payment = Payment::first();

    $response = $this->actingAs($this->admin)
        ->delete(route('payment.destroy', $payment));

    $response->assertRedirect(route('payment.index'));
    $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
});
