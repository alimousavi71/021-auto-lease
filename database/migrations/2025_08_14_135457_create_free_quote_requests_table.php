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
        Schema::create('free_quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->foreignId('car_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_number');
            $table->string('zip_code');
            $table->boolean('know_vehicle')->comment('1 = Yes, 0 = Prefer to speak to 021 Auto Leasing');
            $table->string('credit_score'); // e.g., 700+, 660-669, etc.
            $table->boolean('working_with_021_auto_leasing')->comment('1 = Yes, 0 = No');
            $table->string('purchase_timeframe'); // e.g., "As soon as possible"
            $table->boolean('trading_current_vehicle')->comment('1 = Yes, 0 = No');
            $table->text('additional_information')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('free_quote_requests');
    }
};
