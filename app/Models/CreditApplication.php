<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'birthday',
        'social_security_number',
        'address',
        'rent_or_own',
        'monthly_housing_payment',
        'residence_duration',
        'employer_name',
        'job_title',
        'employment_duration',
        'gross_monthly_income',
        'work_phone_number',
        'work_address',
        'additional_income',
        'applicant_type',
        'driver_license_front',
        'driver_license_back',
        'insurance_proof',
        'credit_card_information',
        'currently_working_with_nova_pro',
        'employer_address',
        'employer_phone_number',
        'signature',
        'is_seen',
    ];

    protected $casts = [
        'birthday' => 'date',
        'monthly_housing_payment' => 'decimal:2',
        'gross_monthly_income' => 'decimal:2',
        'is_seen' => 'boolean',
    ];
}
