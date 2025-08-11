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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Car name/description
            $table->text('description')->nullable(); // Detailed description

            // Basic Information
            $table->string('condition'); // New, Used, etc.
            $table->string('stock_number')->unique(); // AB9084329457
            $table->string('vin_number')->unique(); // 39847059856
            $table->year('year'); // 2024

            // Specifications
            $table->integer('seats'); // 7
            $table->integer('city_mpg'); // 20
            $table->integer('highway_mpg'); // 24
            $table->integer('cylinders'); // 6
            $table->string('fuel_type'); // Petrol, Diesel, Electric, etc.
            $table->integer('doors'); // 4
            $table->string('color'); // Blue,Gray
            $table->string('transmission'); // Auto, Manual
            $table->decimal('engine_size', 3, 1); // 2.9
            $table->string('drive_type'); // AWD - All-wheel drive

            // Pricing Information
            $table->decimal('dealer_price', 10, 2); // $692.00
            $table->decimal('monthly_payment', 10, 2); // $477.00
            $table->decimal('due_at_signing', 10, 2); // $2,500.00
            $table->integer('term_months'); // 41 months
            $table->integer('miles_per_year'); // 15,000

            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
