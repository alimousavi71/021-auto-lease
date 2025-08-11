<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Feature;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a sample car based on the image specifications
        $car = Car::create([
            'name' => '2024 Luxury SUV',
            'description' => 'Premium SUV with advanced features and comfortable interior. Perfect for family trips and daily commuting.',
            'condition' => 'New',
            'stock_number' => 'AB9084329457',
            'vin_number' => '39847059856',
            'year' => 2024,
            'seats' => 7,
            'city_mpg' => 20,
            'highway_mpg' => 24,
            'cylinders' => 6,
            'fuel_type' => 'Petrol',
            'doors' => 4,
            'color' => 'Blue,Gray',
            'transmission' => 'Auto',
            'engine_size' => 2.9,
            'drive_type' => 'AWD - All-wheel drive',
            'dealer_price' => 692.00,
            'monthly_payment' => 477.00,
            'due_at_signing' => 2500.00,
            'term_months' => 41,
            'miles_per_year' => 15000,
            'is_active' => true,
            'is_featured' => true,
        ]);

        // Attach features from the image
        $featureNames = [
            'Touch Screen',
            'Anti Lock Braking System',
            'Power Windows Rear',
            'Power Windows Front',
            'Air Conditioner',
            'Alloy Wheels',
            'Multi-function Steering Wheel',
            'Engine Start Stop Button',
            'Passenger Airbag',
            'Power Adjustable Exterior Rear View Mirror',
            'Fog Lights - Front',
            'Automatic Climate Control',
            'Power Steering',
            'Driver Airbag',
        ];

        $features = Feature::whereIn('name', $featureNames)->get();
        $car->features()->attach($features);

        // Create additional sample cars
        $sampleCars = [
            [
                'name' => '2024 Compact Sedan',
                'description' => 'Efficient and stylish compact sedan perfect for city driving.',
                'condition' => 'New',
                'stock_number' => 'CD1234567890',
                'vin_number' => '12345678901',
                'year' => 2024,
                'seats' => 5,
                'city_mpg' => 28,
                'highway_mpg' => 35,
                'cylinders' => 4,
                'fuel_type' => 'Petrol',
                'doors' => 4,
                'color' => 'White,Black',
                'transmission' => 'Auto',
                'engine_size' => 2.0,
                'drive_type' => 'FWD - Front-wheel drive',
                'dealer_price' => 450.00,
                'monthly_payment' => 320.00,
                'due_at_signing' => 2000.00,
                'term_months' => 36,
                'miles_per_year' => 12000,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => '2024 Electric Hatchback',
                'description' => 'Zero-emission electric vehicle with modern technology and eco-friendly design.',
                'condition' => 'New',
                'stock_number' => 'EH9876543210',
                'vin_number' => '98765432109',
                'year' => 2024,
                'seats' => 5,
                'city_mpg' => 130, // MPGe for electric
                'highway_mpg' => 110, // MPGe for electric
                'cylinders' => 0, // Electric
                'fuel_type' => 'Electric',
                'doors' => 5,
                'color' => 'Red,Silver',
                'transmission' => 'Auto',
                'engine_size' => 0.0, // Electric motor
                'drive_type' => 'FWD - Front-wheel drive',
                'dealer_price' => 550.00,
                'monthly_payment' => 380.00,
                'due_at_signing' => 3000.00,
                'term_months' => 48,
                'miles_per_year' => 10000,
                'is_active' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($sampleCars as $carData) {
            $newCar = Car::create($carData);

            // Attach some common features
            $commonFeatures = Feature::whereIn('name', [
                'Touch Screen',
                'Air Conditioner',
                'Power Windows Front',
                'Bluetooth Connectivity',
                'Backup Camera',
                'Keyless Entry',
            ])->get();

            $newCar->features()->attach($commonFeatures);
        }
    }
}
