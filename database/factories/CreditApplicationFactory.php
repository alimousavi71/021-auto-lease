<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CreditApplication>
 */
class CreditApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'birthday' => fake()->date(),
            'social_security_number' => fake()->numerify('###-##-####'),
            'address' => fake()->address(),
            'rent_or_own' => fake()->randomElement(['Rent', 'Own', 'Living with parents/friends', 'Other']),
            'monthly_housing_payment' => fake()->randomFloat(2, 500, 3000),
            'residence_duration' => fake()->randomElement(['1 year', '2 years', '3 years', '5 years', '10 years']),
            'employer_name' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'employment_duration' => fake()->randomElement(['1 year', '2 years', '3 years', '5 years', '10 years']),
            'gross_monthly_income' => fake()->randomFloat(2, 2000, 10000),
            'work_phone_number' => fake()->phoneNumber(),
            'work_address' => fake()->address(),
            'additional_income' => fake()->optional()->text(),
            'applicant_type' => fake()->randomElement(['Primary applicant', 'Cosigner']),
            'driver_license_front' => 'sample-front.jpg',
            'driver_license_back' => 'sample-back.jpg',
            'insurance_proof' => 'sample-insurance.jpg',
            'credit_card_information' => fake()->text(),
            'currently_working_with_nova_pro' => fake()->randomElement(['Yes', 'No']),
            'employer_address' => fake()->address(),
            'employer_phone_number' => fake()->phoneNumber(),
            'signature' => fake()->name(),
        ];
    }
}
