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
        Schema::create('credit_applications', function (Blueprint $table) {
            $table->id();

            // Personal Info
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_number');
            $table->date('birthday');
            $table->string('social_security_number');
            $table->string('address');

            // Housing Info
            $table->enum('rent_or_own', ['Rent', 'Own', 'Living with parents/friends', 'Other']);
            $table->decimal('monthly_housing_payment', 10, 2);
            $table->string('residence_duration'); // Could be months/years

            // Employment Info
            $table->string('employer_name');
            $table->string('job_title');
            $table->string('employment_duration');
            $table->decimal('gross_monthly_income', 10, 2);
            $table->string('work_phone_number');
            $table->string('work_address');
            $table->text('additional_income')->nullable();

            // Application role
            $table->enum('applicant_type', ['Primary applicant', 'Cosigner']);

            // Uploads
            $table->string('driver_license_front');
            $table->string('driver_license_back');
            $table->string('insurance_proof');

            // Credit Info
            $table->string('credit_card_information');

            // 021 Auto Leasing Info
            $table->enum('currently_working_with_nova_pro', ['Yes', 'No']);
            $table->string('employer_address');
            $table->string('employer_phone_number');

            // Signature
            $table->text('signature');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_applications');
    }
};
