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
        // Create 10 sample cars with diverse specifications
        $sampleCars = [
            [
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
            ],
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
                'city_mpg' => 130,
                'highway_mpg' => 110,
                'cylinders' => 0,
                'fuel_type' => 'Electric',
                'doors' => 5,
                'color' => 'Red,Silver',
                'transmission' => 'Auto',
                'engine_size' => 0.0,
                'drive_type' => 'FWD - Front-wheel drive',
                'dealer_price' => 550.00,
                'monthly_payment' => 380.00,
                'due_at_signing' => 3000.00,
                'term_months' => 48,
                'miles_per_year' => 10000,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => '2023 Sports Coupe',
                'description' => 'High-performance sports coupe with aggressive styling and turbocharged engine.',
                'condition' => 'Used',
                'stock_number' => 'SC7854123690',
                'vin_number' => '78541236907',
                'year' => 2023,
                'seats' => 4,
                'city_mpg' => 22,
                'highway_mpg' => 30,
                'cylinders' => 4,
                'fuel_type' => 'Petrol',
                'doors' => 2,
                'color' => 'Black,Red',
                'transmission' => 'Manual',
                'engine_size' => 2.0,
                'drive_type' => 'RWD - Rear-wheel drive',
                'dealer_price' => 785.00,
                'monthly_payment' => 525.00,
                'due_at_signing' => 3500.00,
                'term_months' => 60,
                'miles_per_year' => 12000,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => '2024 Full-Size Pickup',
                'description' => 'Heavy-duty pickup truck built for work and adventure with impressive towing capacity.',
                'condition' => 'New',
                'stock_number' => 'PK3692581470',
                'vin_number' => '36925814705',
                'year' => 2024,
                'seats' => 5,
                'city_mpg' => 16,
                'highway_mpg' => 22,
                'cylinders' => 8,
                'fuel_type' => 'Petrol',
                'doors' => 4,
                'color' => 'White,Gray',
                'transmission' => 'Auto',
                'engine_size' => 5.7,
                'drive_type' => '4WD - Four-wheel drive',
                'dealer_price' => 890.00,
                'monthly_payment' => 620.00,
                'due_at_signing' => 4000.00,
                'term_months' => 72,
                'miles_per_year' => 15000,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => '2024 Hybrid SUV',
                'description' => 'Eco-friendly hybrid SUV combining fuel efficiency with spacious interior.',
                'condition' => 'New',
                'stock_number' => 'HS1597534826',
                'vin_number' => '15975348261',
                'year' => 2024,
                'seats' => 8,
                'city_mpg' => 35,
                'highway_mpg' => 32,
                'cylinders' => 4,
                'fuel_type' => 'Hybrid',
                'doors' => 4,
                'color' => 'Silver,Blue',
                'transmission' => 'CVT',
                'engine_size' => 2.5,
                'drive_type' => 'AWD - All-wheel drive',
                'dealer_price' => 625.00,
                'monthly_payment' => 445.00,
                'due_at_signing' => 2800.00,
                'term_months' => 48,
                'miles_per_year' => 12000,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => '2023 Luxury Wagon',
                'description' => 'Premium station wagon offering luxury features with practical cargo space.',
                'condition' => 'Used',
                'stock_number' => 'LW8529637410',
                'vin_number' => '85296374108',
                'year' => 2023,
                'seats' => 5,
                'city_mpg' => 24,
                'highway_mpg' => 31,
                'cylinders' => 6,
                'fuel_type' => 'Petrol',
                'doors' => 4,
                'color' => 'Dark Blue,Beige',
                'transmission' => 'Auto',
                'engine_size' => 3.0,
                'drive_type' => 'AWD - All-wheel drive',
                'dealer_price' => 720.00,
                'monthly_payment' => 495.00,
                'due_at_signing' => 3200.00,
                'term_months' => 48,
                'miles_per_year' => 10000,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => '2024 Convertible Roadster',
                'description' => 'Open-top driving experience with premium sound system and sport-tuned suspension.',
                'condition' => 'New',
                'stock_number' => 'CR4758962130',
                'vin_number' => '47589621304',
                'year' => 2024,
                'seats' => 2,
                'city_mpg' => 20,
                'highway_mpg' => 28,
                'cylinders' => 6,
                'fuel_type' => 'Petrol',
                'doors' => 2,
                'color' => 'Red,Yellow',
                'transmission' => 'Auto',
                'engine_size' => 3.0,
                'drive_type' => 'RWD - Rear-wheel drive',
                'dealer_price' => 950.00,
                'monthly_payment' => 675.00,
                'due_at_signing' => 4500.00,
                'term_months' => 60,
                'miles_per_year' => 8000,
                'is_active' => true,
                'is_featured' => true,
            ],
            [
                'name' => '2023 Crossover SUV',
                'description' => 'Versatile crossover SUV perfect for families with excellent safety ratings.',
                'condition' => 'Used',
                'stock_number' => 'CS6321478590',
                'vin_number' => '63214785906',
                'year' => 2023,
                'seats' => 7,
                'city_mpg' => 25,
                'highway_mpg' => 30,
                'cylinders' => 4,
                'fuel_type' => 'Petrol',
                'doors' => 4,
                'color' => 'White,Silver',
                'transmission' => 'Auto',
                'engine_size' => 2.4,
                'drive_type' => 'FWD - Front-wheel drive',
                'dealer_price' => 485.00,
                'monthly_payment' => 340.00,
                'due_at_signing' => 2200.00,
                'term_months' => 42,
                'miles_per_year' => 12000,
                'is_active' => true,
                'is_featured' => false,
            ],
            [
                'name' => '2024 Economy Hatchback',
                'description' => 'Budget-friendly hatchback with excellent fuel economy and modern infotainment.',
                'condition' => 'New',
                'stock_number' => 'EH9517428630',
                'vin_number' => '95174286309',
                'year' => 2024,
                'seats' => 5,
                'city_mpg' => 32,
                'highway_mpg' => 40,
                'cylinders' => 3,
                'fuel_type' => 'Petrol',
                'doors' => 5,
                'color' => 'Green,Orange',
                'transmission' => 'Manual',
                'engine_size' => 1.0,
                'drive_type' => 'FWD - Front-wheel drive',
                'dealer_price' => 295.00,
                'monthly_payment' => 210.00,
                'due_at_signing' => 1500.00,
                'term_months' => 36,
                'miles_per_year' => 15000,
                'is_active' => true,
                'is_featured' => false,
            ],
        ];

        // Define feature sets for different car categories
        $luxuryFeatures = [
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
            'Leather Seats',
            'Navigation System',
            'Premium Audio System',
            'Sunroof'
        ];

        $standardFeatures = [
            'Touch Screen',
            'Air Conditioner',
            'Power Windows Front',
            'Bluetooth Connectivity',
            'Backup Camera',
            'Keyless Entry',
            'Anti Lock Braking System',
            'Driver Airbag',
            'Passenger Airbag',
            'Power Steering'
        ];

        $basicFeatures = [
            'Air Conditioner',
            'Power Steering',
            'Driver Airbag',
            'Passenger Airbag',
            'Anti Lock Braking System',
            'Power Windows Front'
        ];

        $sportsFeatures = [
            'Touch Screen',
            'Anti Lock Braking System',
            'Alloy Wheels',
            'Multi-function Steering Wheel',
            'Engine Start Stop Button',
            'Driver Airbag',
            'Passenger Airbag',
            'Sport Mode',
            'Performance Tires',
            'Racing Seats',
            'Premium Audio System'
        ];

        // Create each car and assign appropriate features
        foreach ($sampleCars as $index => $carData) {
            $car = Car::create($carData);

            // Assign features based on car type and price
            $featuresToAttach = [];

            if ($carData['dealer_price'] >= 800) {
                // Luxury cars
                $featuresToAttach = $luxuryFeatures;
            } elseif ($carData['doors'] == 2 && strpos($carData['name'], 'Sports') !== false) {
                // Sports cars
                $featuresToAttach = $sportsFeatures;
            } elseif ($carData['dealer_price'] >= 400) {
                // Mid-range cars
                $featuresToAttach = $standardFeatures;
            } else {
                // Budget cars
                $featuresToAttach = $basicFeatures;
            }

            // Add electric-specific features
            if ($carData['fuel_type'] === 'Electric') {
                $featuresToAttach = array_merge($featuresToAttach, [
                    'Fast Charging',
                    'Regenerative Braking',
                    'Electric Range Display'
                ]);
            }

            // Add hybrid-specific features
            if ($carData['fuel_type'] === 'Hybrid') {
                $featuresToAttach = array_merge($featuresToAttach, [
                    'Eco Mode',
                    'Hybrid Display',
                    'Energy Monitor'
                ]);
            }

            // Attach features that exist in the database
            $features = Feature::whereIn('name', $featuresToAttach)->get();
            if ($features->isNotEmpty()) {
                $car->features()->attach($features);
            }
        }
    }
}
