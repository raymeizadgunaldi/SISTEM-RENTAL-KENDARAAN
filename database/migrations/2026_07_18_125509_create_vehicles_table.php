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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('vehicle_categories')->cascadeOnDelete();
            $table->string('brand');
            $table->string('model');
            $table->string('license_plate')->unique();
            $table->integer('year');
            $table->string('color');
            $table->enum('status', ['Available', 'Rented', 'Maintenance', 'OutOfService'])->default('Available');
            $table->enum('fuel_type', ['Gasoline', 'Diesel', 'Electric'])->default('Gasoline');
            $table->integer('current_mileage')->default(0);
            $table->integer('last_service_mileage')->default(0);
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
