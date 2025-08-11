<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            // Column 1 from the image
            ['name' => 'Touch Screen', 'icon' => 'fas fa-tablet-alt'],
            ['name' => 'Anti Lock Braking System', 'icon' => 'fas fa-shield-alt'],
            ['name' => 'Power Windows Rear', 'icon' => 'fas fa-window-maximize'],
            ['name' => 'Power Windows Front', 'icon' => 'fas fa-window-maximize'],
            ['name' => 'Air Conditioner', 'icon' => 'fas fa-snowflake'],

            // Column 2 from the image
            ['name' => 'Alloy Wheels', 'icon' => 'fas fa-circle'],
            ['name' => 'Multi-function Steering Wheel', 'icon' => 'fas fa-steering-wheel'],
            ['name' => 'Engine Start Stop Button', 'icon' => 'fas fa-power-off'],
            ['name' => 'Passenger Airbag', 'icon' => 'fas fa-user-shield'],
            ['name' => 'Power Adjustable Exterior Rear View Mirror', 'icon' => 'fas fa-mirror'],

            // Column 3 from the image
            ['name' => 'Fog Lights - Front', 'icon' => 'fas fa-lightbulb'],
            ['name' => 'Automatic Climate Control', 'icon' => 'fas fa-thermometer-half'],
            ['name' => 'Power Steering', 'icon' => 'fas fa-cog'],
            ['name' => 'Driver Airbag', 'icon' => 'fas fa-user-shield'],

            // Additional common features
            ['name' => 'Bluetooth Connectivity', 'icon' => 'fas fa-bluetooth'],
            ['name' => 'USB Ports', 'icon' => 'fas fa-usb'],
            ['name' => 'Backup Camera', 'icon' => 'fas fa-camera'],
            ['name' => 'Cruise Control', 'icon' => 'fas fa-tachometer-alt'],
            ['name' => 'Keyless Entry', 'icon' => 'fas fa-key'],
            ['name' => 'Remote Start', 'icon' => 'fas fa-play'],
            ['name' => 'Heated Seats', 'icon' => 'fas fa-fire'],
            ['name' => 'Leather Seats', 'icon' => 'fas fa-chair'],
            ['name' => 'Sunroof', 'icon' => 'fas fa-sun'],
            ['name' => 'Navigation System', 'icon' => 'fas fa-map-marker-alt'],
            ['name' => 'Apple CarPlay', 'icon' => 'fab fa-apple'],
            ['name' => 'Android Auto', 'icon' => 'fab fa-android'],
            ['name' => 'Lane Departure Warning', 'icon' => 'fas fa-exclamation-triangle'],
            ['name' => 'Blind Spot Monitoring', 'icon' => 'fas fa-eye'],
            ['name' => 'Forward Collision Warning', 'icon' => 'fas fa-car-crash'],
            ['name' => 'Adaptive Cruise Control', 'icon' => 'fas fa-car'],
            ['name' => 'Parking Sensors', 'icon' => 'fas fa-signal'],
            ['name' => '360 Degree Camera', 'icon' => 'fas fa-camera-retro'],
            ['name' => 'Wireless Charging', 'icon' => 'fas fa-charging-station'],
            ['name' => 'Premium Sound System', 'icon' => 'fas fa-volume-up'],
            ['name' => 'Third Row Seating', 'icon' => 'fas fa-users'],
            ['name' => 'Roof Rails', 'icon' => 'fas fa-bars'],
            ['name' => 'Towing Package', 'icon' => 'fas fa-truck'],
            ['name' => 'Off-road Package', 'icon' => 'fas fa-mountain'],
        ];

        foreach ($features as $feature) {
            Feature::updateOrCreate(
                ['name' => $feature['name']],
                [
                    'icon' => $feature['icon'],
                    'is_active' => true,
                ]
            );
        }
    }
}
