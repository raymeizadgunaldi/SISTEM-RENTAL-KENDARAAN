<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->restrictOnDelete();
            $table->foreignId('driver_id')->constrained('drivers')->restrictOnDelete();
            $table->datetime('booking_date');
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->datetime('actual_return_date')->nullable();
            $table->integer('start_mileage')->default(0);
            $table->integer('end_mileage')->nullable();
            $table->decimal('total_price', 15, 2)->default(0);
            $table->enum('status', ['Pending', 'Approved', 'Ongoing', 'Completed', 'Cancelled'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
