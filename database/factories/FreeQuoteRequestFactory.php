<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FreeQuoteRequest>
 */
class FreeQuoteRequestFactory extends Factory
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
            'zip_code' => fake()->postcode(),
            'know_vehicle' => fake()->boolean(),
            'credit_score' => fake()->randomElement([
                'Excellent (720+)',
                'Good (690-719)',
                'Fair (630-689)',
                'Poor (300-629)',
                'I don\'t know'
            ]),
            'working_with_021_auto_leasing' => fake()->boolean(),
            'purchase_timeframe' => fake()->randomElement([
                'As soon as possible',
                'Within 30 days',
                'Within 60 days',
                'Within 90 days',
                'More than 90 days'
            ]),
            'trading_current_vehicle' => fake()->boolean(),
            'additional_information' => fake()->optional()->text(),
            'car_id' => fake()->optional()->randomElement(Car::pluck('id')->toArray()),
        ];
    }
}
