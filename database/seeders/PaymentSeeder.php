<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Rental;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find rentals for Budi and Joko
        $budiRental = Rental::whereHas('driver', fn($q) => $q->where('name', 'Budi Santoso'))->first();
        $jokoRental = Rental::whereHas('driver', fn($q) => $q->where('name', 'Joko Purwanto'))->first();

        if ($budiRental) {
            Payment::updateOrCreate(
                ['rental_id' => $budiRental->id],
                [
                    'rental_id' => $budiRental->id,
                    'payment_method' => 'Bank Transfer',
                    'payment_date' => '2026-07-14 09:00:00',
                    'amount' => $budiRental->total_price,
                    'status' => 'Paid',
                    'payment_proof_path' => 'img/payments/proof_alice.jpg',
                ]
            );
        }

        if ($jokoRental) {
            Payment::updateOrCreate(
                ['rental_id' => $jokoRental->id],
                [
                    'rental_id' => $jokoRental->id,
                    'payment_method' => 'E-Wallet',
                    'payment_date' => '2026-07-17 11:30:00',
                    'amount' => $jokoRental->total_price,
                    'status' => 'Paid',
                    'payment_proof_path' => 'img/payments/proof_bob.jpg',
                ]
            );
        }
    }
}
